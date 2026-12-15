"""Genera ilustraciones provisionales (placeholders) en WebP con las dimensiones finales.
Uso: python3 tools/placeholders.py   (se sustituyen por las ilustraciones reales con tools/optimizar-imagenes.py)"""
import os
from PIL import Image, ImageDraw, ImageFont
BASE = os.path.join(os.path.dirname(__file__), '..', 'assets', 'img')
IMGS = {
    'hero-oso-cerrajero-chueca': (1200, 1000),
    'servicio-apertura-puertas': (1200, 800),
    'servicio-cambio-cerradura': (1200, 800),
    'servicio-cerrojos-antibumping': (1200, 800),
    'servicio-cierres-metalicos': (1200, 800),
    'quienes-somos-chueca': (1200, 800),
    'contacto-urgencias-chueca': (1200, 800),
}
PAL = ['#D95D48', '#D99B26', '#5E8C6A', '#1F4E5F', '#6B4C6E']
def font(size):
    for p in ['/usr/share/fonts/truetype/dejavu/DejaVuSerif-Bold.ttf', '/usr/share/fonts/truetype/dejavu/DejaVuSans-Bold.ttf']:
        if os.path.exists(p):
            return ImageFont.truetype(p, size)
    return ImageFont.load_default()
for name, (w, h) in IMGS.items():
    im = Image.new('RGB', (w, h), '#FAF8F5')
    d = ImageDraw.Draw(im)
    d.rectangle([24, 24, w - 25, h - 25], outline='#1A1D20', width=3)
    for i, c in enumerate(PAL):
        d.rectangle([24, 24 + i * 14, 40, 34 + i * 14], fill=c)
    cx, cy = w // 2, h // 2 - 40
    d.ellipse([cx - 150, cy - 140, cx - 70, cy - 60], fill='#1F4E5F')
    d.ellipse([cx + 70, cy - 140, cx + 150, cy - 60], fill='#1F4E5F')
    d.ellipse([cx - 140, cy - 120, cx + 140, cy + 160], fill='#1F4E5F')
    d.ellipse([cx - 32, cy - 20, cx + 32, cy + 44], fill='#D99B26')
    d.polygon([(cx - 22, cy + 30), (cx + 22, cy + 30), (cx + 36, cy + 120), (cx - 36, cy + 120)], fill='#D99B26')
    f = font(40)
    t = 'Ilustración pendiente · ' + name + '.webp'
    tw = d.textlength(t, font=f)
    d.text(((w - tw) / 2, h - 150), t, fill='#1A1D20', font=f)
    im.save(os.path.join(BASE, name + '.webp'), 'WEBP', quality=80, method=6)
    im.resize((600, int(h * 600 / w)), Image.LANCZOS).save(os.path.join(BASE, name + '-600.webp'), 'WEBP', quality=80, method=6)
print('ok')
