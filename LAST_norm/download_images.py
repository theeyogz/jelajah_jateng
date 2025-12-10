"""
Script untuk download dan konversi gambar dari data.js ke format PNG
"""
import requests
from PIL import Image
from io import BytesIO
import re
import os
from pathlib import Path

def clean_filename(text):
    """Membersihkan nama file dari karakter tidak valid"""
    # Hapus/ganti karakter yang tidak valid untuk nama file
    text = re.sub(r'[<>:"/\\|?*]', '', text)
    text = text.strip()
    # Ganti spasi dengan underscore
    text = text.replace(' ', '_')
    return text.lower()

def read_data_js():
    """Membaca file data.js dan extract informasi wisata"""
    with open('js/data.js', 'r', encoding='utf-8') as f:
        content = f.read()
    
    # Extract array semuaWisata menggunakan regex
    # Cari semua objek dengan id, nama, dan gambar
    pattern = r'\{[^}]*id:\s*(\d+)[^}]*nama:\s*"([^"]+)"[^}]*gambar:\s*"([^"]+)"[^}]*\}'
    matches = re.findall(pattern, content, re.DOTALL)
    
    wisata_list = []
    for match in matches:
        wisata_list.append({
            'id': int(match[0]),
            'nama': match[1],
            'gambar': match[2]
        })
    
    return wisata_list

def download_and_convert(url, filename, output_dir='img/downloaded'):
    """Download gambar dari URL dan konversi ke PNG"""
    try:
        # Buat folder output jika belum ada
        Path(output_dir).mkdir(parents=True, exist_ok=True)
        
        # Skip jika sudah file lokal (bukan URL)
        if not url.startswith('http'):
            print(f"⏭️  Skipped: {filename} (sudah file lokal: {url})")
            return True
        
        # Download gambar
        print(f"📥 Downloading: {filename}...")
        headers = {
            'User-Agent': 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36'
        }
        response = requests.get(url, headers=headers, timeout=30)
        response.raise_for_status()
        
        # Buka gambar dari bytes
        img = Image.open(BytesIO(response.content))
        
        # Konversi ke RGB jika mode RGBA atau P (untuk PNG compatibility)
        if img.mode in ('RGBA', 'LA', 'P'):
            # Buat background putih
            background = Image.new('RGB', img.size, (255, 255, 255))
            if img.mode == 'P':
                img = img.convert('RGBA')
            background.paste(img, mask=img.split()[-1] if img.mode == 'RGBA' else None)
            img = background
        elif img.mode != 'RGB':
            img = img.convert('RGB')
        
        # Simpan sebagai PNG
        output_path = os.path.join(output_dir, filename)
        img.save(output_path, 'PNG', optimize=True)
        
        print(f"✅ Saved: {output_path}")
        return True
        
    except Exception as e:
        print(f"❌ Error downloading {filename}: {str(e)}")
        return False

def main():
    """Main function"""
    print("=" * 60)
    print("IMAGE DOWNLOADER & CONVERTER TO PNG")
    print("=" * 60)
    print()
    
    # Baca data dari data.js
    print("📖 Reading data.js...")
    wisata_list = read_data_js()
    print(f"✅ Found {len(wisata_list)} wisata entries\n")
    
    # Download dan konversi setiap gambar
    success_count = 0
    failed_count = 0
    
    for wisata in wisata_list:
        id_num = wisata['id']
        nama = wisata['nama']
        url = wisata['gambar']
        
        # Buat nama file: nama.png (lowercase, spasi jadi underscore)
        filename = nama.lower().replace(' ', '_')
        # Hapus karakter special tapi keep underscore
        filename = re.sub(r'[^a-z0-9_]', '', filename)
        filename = f"{filename}.png"
        
        if download_and_convert(url, filename):
            success_count += 1
        else:
            failed_count += 1
        
        print()  # Blank line between downloads
    
    # Summary
    print("=" * 60)
    print("SUMMARY")
    print("=" * 60)
    print(f"✅ Success: {success_count}")
    print(f"❌ Failed:  {failed_count}")
    print(f"📁 Images saved in: img/downloaded/")
    print()

if __name__ == "__main__":
    main()
