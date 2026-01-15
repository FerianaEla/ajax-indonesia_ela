import pandas as pd

DATA_PATH = "api-wilayah-indonesia/data/"

# CSV tanpa header
provinsi = pd.read_csv(DATA_PATH + "provinces.csv", header=None, names=["id", "name"])
kabupaten = pd.read_csv(DATA_PATH + "regencies.csv", header=None, names=["id", "province_id", "name"])
kecamatan = pd.read_csv(DATA_PATH + "districts.csv", header=None, names=["id", "regency_id", "name"])
kelurahan = pd.read_csv(DATA_PATH + "villages.csv", header=None, names=["id", "district_id", "name"])

with open("sql/indonesia.sql", "w", encoding="utf-8") as f:
    f.write("CREATE DATABASE IF NOT EXISTS db_wilayah;\nUSE db_wilayah;\n\n")

    f.write("""CREATE TABLE provinsi (
  id VARCHAR(10) PRIMARY KEY,
  nama VARCHAR(100)
);\n\n""")

    f.write("""CREATE TABLE kabupaten (
  id VARCHAR(10) PRIMARY KEY,
  provinsi_id VARCHAR(10),
  nama VARCHAR(100)
);\n\n""")

    f.write("""CREATE TABLE kecamatan (
  id VARCHAR(10) PRIMARY KEY,
  kabupaten_id VARCHAR(10),
  nama VARCHAR(100)
);\n\n""")

    f.write("""CREATE TABLE kelurahan (
  id VARCHAR(10) PRIMARY KEY,
  kecamatan_id VARCHAR(10),
  nama VARCHAR(100)
);\n\n""")

    for _, row in provinsi.iterrows():
        f.write(f"INSERT INTO provinsi (id, nama) VALUES ('{row['id']}', '{row['name'].replace("'", "''")}');\n")

    f.write("\n-- Kabupaten\n")
    for _, row in kabupaten.iterrows():
        f.write(f"INSERT INTO kabupaten (id, provinsi_id, nama) VALUES ('{row['id']}', '{row['province_id']}', '{row['name'].replace("'", "''")}');\n")

    f.write("\n-- Kecamatan\n")
    for _, row in kecamatan.iterrows():
        f.write(f"INSERT INTO kecamatan (id, kabupaten_id, nama) VALUES ('{row['id']}', '{row['regency_id']}', '{row['name'].replace("'", "''")}');\n")

    f.write("\n-- Kelurahan\n")
    for _, row in kelurahan.iterrows():
        f.write(f"INSERT INTO kelurahan (id, kecamatan_id, nama) VALUES ('{row['id']}', '{row['district_id']}', '{row['name'].replace("'", "''")}');\n")

print("✅ File SQL berhasil dibuat: sql/indonesia.sql")
