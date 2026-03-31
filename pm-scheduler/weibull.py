import sys
import os
import json

print("PYTHON DIGUNAKAN:", sys.executable)

try:
    import mysql.connector
    import pandas as pd
    import numpy as np
    from scipy.stats import weibull_min
except ImportError as e:
    print(f"Gagal memuat library: {str(e)}")
    sys.exit(1)

try:
    db = mysql.connector.connect(
        host="localhost",
        user="root",
        password="",
        database="kp_indhira1",
        port=3306,
        auth_plugin='mysql_native_password'
    )
    cursor = db.cursor(dictionary=True)
except mysql.connector.Error as err:
    print(f"Error Koneksi Database: {err}")
    sys.exit(1)

try:
    print("Mengambil data dari database...")
    cursor.execute("""
        SELECT EQUIP_NO, RAISED_DATE 
        FROM history_maintenances 
        ORDER BY EQUIP_NO, RAISED_DATE
    """)
    rows = cursor.fetchall()
except Exception as e:
    print(f"Gagal mengambil data: {str(e)}")
    db.close()
    sys.exit(1)

if not rows:
    print("Tidak ada data history untuk diproses.")
    db.close()
    sys.exit()

try:
    df = pd.DataFrame(rows)
    df['RAISED_DATE'] = pd.to_datetime(df['RAISED_DATE'])
except Exception as e:
    print(f"Gagal preprocessing data: {str(e)}")
    db.close()
    sys.exit(1)

print(f"Memproses {len(df)} data history untuk {df['EQUIP_NO'].nunique()} alat...")

for equip, group in df.groupby('EQUIP_NO'):
    group = group.sort_values('RAISED_DATE')
    diffs = group['RAISED_DATE'].diff().dt.days.dropna().tolist()

    beta = 0.0
    eta = 0.0
    sum_next_day = 30

    try:
        if len(diffs) > 1:
            shape, loc, scale = weibull_min.fit(diffs, floc=0)
            beta = float(shape)
            eta = float(scale)

            target_r = 0.90
            if beta > 0:
                t0 = eta * ((-np.log(target_r)) ** (1 / beta))
                sum_next_day = int(np.floor(t0))

        elif len(diffs) == 1:
            sum_next_day = int(diffs[0])
            beta = 1.0
            eta = float(diffs[0])

        else:
            sum_next_day = 30
            beta = 0.0
            eta = 0.0

        if sum_next_day < 1:
            sum_next_day = 30

        if sum_next_day > 365:
            sum_next_day = 365

        query = """
        INSERT INTO counting_next_pm 
        (EQUIP_NO, selisih_hari, eta, beta, sum_next_day, created_at, updated_at)
        VALUES (%s, %s, %s, %s, %s, NOW(), NOW())
        ON DUPLICATE KEY UPDATE 
            selisih_hari = VALUES(selisih_hari),
            eta = VALUES(eta),
            beta = VALUES(beta),
            sum_next_day = VALUES(sum_next_day),
            updated_at = NOW()
        """

        cursor.execute(query, (
            equip,
            json.dumps(diffs),
            eta,
            beta,
            sum_next_day
        ))

    except Exception as e:
        print(f"Gagal memproses alat {equip}: {str(e)}")
        continue

try:
    db.commit()
    cursor.close()
    db.close()
except Exception as e:
    print(f"Gagal commit database: {str(e)}")
    sys.exit(1)

print("PERHITUNGAN SELESAI!")
