FROM python:3.10-slim

WORKDIR /app

# Install dependencies sistem yang diperlukan oleh PyMuPDF (MuPDF binaries)
RUN apt-get update && apt-get install -y --no-install-recommends \
    build-essential \
    libglib2.0-0 \
    libgomp1 \
    && rm -rf /var/lib/apt/lists/*

# Install python packages
COPY requirements.txt .
RUN pip install --no-cache-dir -r requirements.txt

# Salin seluruh file project ke dalam container
COPY . .

# Jalankan server FastAPI dengan Uvicorn
CMD ["uvicorn", "api:app", "--host", "0.0.0.0", "--port", "8000"]
