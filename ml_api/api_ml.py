from fastapi import FastAPI
import joblib
import numpy as np

# =========================
# LOAD MODEL
# =========================
model = joblib.load("model_beasiswa.pkl")
scaler = joblib.load("scaler_beasiswa.pkl")

# =========================
# FASTAPI
# =========================
app = FastAPI()

# =========================
# ROOT
# =========================
@app.get("/")
def home():
    return {"message": "API ML Beasiswa Aktif"}

# =========================
# PREDIKSI
# =========================
@app.get("/prediksi")
def prediksi(
    ekonomi: float,
    nilai_akademik: float,
    kehadiran: float,
    sikap: float,
    pelanggaran: float
):

    # data input
    data = np.array([[
        ekonomi,
        nilai_akademik,
        kehadiran,
        sikap,
        pelanggaran
    ]])

    # scaling
    data_scaled = scaler.transform(data)

    # prediksi
    hasil = model.predict(data_scaled)[0]

    # probabilitas
    probabilitas = model.predict_proba(data_scaled)[0][1]

    return {
        "prediksi": int(hasil),
        "probabilitas": round(float(probabilitas), 4)
    }