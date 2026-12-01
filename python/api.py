import os
from fastapi import FastAPI, HTTPException
from fastapi.responses import FileResponse
from pydantic import BaseModel

# Import fungsi dari generate_sertifikat.py
from generate_sertifikat import generate_certificates

app = FastAPI(title="Sertifikat Generator API")

class CertificateRequest(BaseModel):
    no_sertifikat: str
    nama_peserta: str

@app.post("/generate-sertifikat/")
def generate_sertifikat_api(data: CertificateRequest):
    template_path = "template.pdf"
    
    if not os.path.exists(template_path):
        raise HTTPException(status_code=404, detail="Template PDF tidak ditemukan di server.")
    
    # Bungkus data ke dalam list format yang diterima fungsi generate_certificates
    data_list = [
        {"no_sertifikat": data.no_sertifikat, "nama": data.nama_peserta}
    ]
    
    try:
        # Jalankan fungsi generate dari generate_sertifikat.py
        generate_certificates(template_path, data_list)
        
        # Format nama file output yang dihasilkan
        safe_name = "".join(c if c.isalnum() or c in (' ', '_', '-') else '' for c in data.nama_peserta)
        output_filename = f"sertifikat_{safe_name.strip().replace(' ', '_')}.pdf"
        
        if os.path.exists(output_filename):
            return FileResponse(output_filename, media_type='application/pdf', filename=output_filename)
        else:
            raise HTTPException(status_code=500, detail="File PDF gagal dibuat.")
            
    except Exception as e:
        raise HTTPException(status_code=500, detail=str(e))
