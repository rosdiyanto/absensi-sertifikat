import os
import pymupdf  # PyMuPDF

def generate_certificates(template_path, data_peserta):
    for item in data_peserta:
        no_sertifikat = item["no_sertifikat"]
        nama_peserta = item["nama"]
        
        # Buka template PDF
        doc = pymupdf.open(template_path)
        page = doc[0]  # Mengambil halaman pertama
        
        # Masukkan font kustom langsung ke dokumen (Document-level font embedding)
        font_regular = "helv"
        if os.path.exists("Poppins-Regular.ttf"):
            try:
                font_regular = doc.insert_font(fontfile="Poppins-Regular.ttf", fontname="PoppinsRegular")
            except Exception:
                font_regular = "helv"
                
        font_bold = "Helvetica-Bold"
        if os.path.exists("Poppins-Bold.ttf"):
            try:
                font_bold = doc.insert_font(fontfile="Poppins-Bold.ttf", fontname="PoppinsBold")
            except Exception:
                font_bold = "Helvetica-Bold"
        
        # Cari posisi teks placeholder "xx" dan "##" di PDF
        instances_no = page.search_for("xx")
        instances_nama = page.search_for("##")
        
        # Timpa placeholder "xx" dengan nomor sertifikat
        for inst in instances_no:
            font_size = 15
            page.add_redact_annot(inst)
            page.apply_redactions()
            
            x_center = (inst.x0 + inst.x1) / 2
            rect_box = pymupdf.Rect(x_center - 250, inst.y0 + 2, x_center + 250, inst.y0 + font_size + 14)
            
            page.insert_textbox(
                rect_box, 
                no_sertifikat, 
                fontsize=font_size, 
                fontname=font_regular, 
                align=1, 
                color=(0, 0, 0)
            )
            
        # Timpa placeholder "##" dengan nama peserta
        for inst in instances_nama:
            font_size = 26
            page.add_redact_annot(inst)
            page.apply_redactions()
            
            x_center = (inst.x0 + inst.x1) / 2
            rect_box = pymupdf.Rect(x_center - 300, inst.y0 + 2, x_center + 300, inst.y1 + 32)
            
            page.insert_textbox(
                rect_box, 
                nama_peserta, 
                fontsize=font_size, 
                fontname=font_bold, 
                align=1, 
                color=(0, 0, 0)
            )
            
        # Format nama file output
        safe_name = "".join(c if c.isalnum() or c in (' ', '_', '-') else '' for c in nama_peserta)
        output_filename = f"sertifikat_{safe_name.strip().replace(' ', '_')}.pdf"
        
        doc.save(output_filename)
        doc.close()
        print(f"Berhasil dibuat: {output_filename}")

if __name__ == "__main__":
    data_list = [
        {"no_sertifikat": "16854/KA.01.57/SS-PROASN/IX/2026", "nama": "GUGUN GUNAWAN"}
    ]
    generate_certificates("template.pdf", data_list)
