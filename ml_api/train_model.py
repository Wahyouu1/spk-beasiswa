import pandas as pd
import joblib

from sklearn.model_selection import train_test_split
from sklearn.ensemble import RandomForestClassifier
from sklearn.metrics import accuracy_score, classification_report
from sklearn.preprocessing import StandardScaler

# =========================
# LOAD DATASET
# =========================
data = pd.read_csv('../spk_beasiswa/dataset_beasiswa.csv')

# rapihin nama kolom
data.columns = data.columns.str.strip().str.lower()

print(data.columns)

# =========================
# FITUR & LABEL
# =========================
X = data[['ekonomi','nilai_akademik','kehadiran','sikap','pelanggaran']]
y = data['label']

# =========================
# SCALING
# =========================
scaler = StandardScaler()
X_scaled = scaler.fit_transform(X)

# =========================
# SPLIT DATA
# =========================
X_train, X_test, y_train, y_test = train_test_split(
    X_scaled, y, test_size=0.2, random_state=42
)

# =========================
# TRAIN MODEL
# =========================
model = RandomForestClassifier(n_estimators=100, random_state=42)
model.fit(X_train, y_train)

# =========================
# PREDIKSI
# =========================
y_pred = model.predict(X_test)

# =========================
# EVALUASI
# =========================
print("Akurasi:", accuracy_score(y_test, y_pred))
print(classification_report(y_test, y_pred))

# =========================
# SIMPAN MODEL
# =========================
joblib.dump(model, 'model_beasiswa.pkl')
joblib.dump(scaler, 'scaler_beasiswa.pkl')

print("Model berhasil disimpan!")