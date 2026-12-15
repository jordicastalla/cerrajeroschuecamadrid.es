"""Convierte las ilustraciones reales a WebP (calidad 85) con las dimensiones que espera el tema.
Uso: python3 tools/optimizar-imagenes.py origen.png hero-oso-cerrajero-chueca
Recorta al ratio del tema (centrado) y genera <nombre>.webp (1200px), <nombre>-800.webp, <nombre>-680.webp y <nombre>-600.webp."""
import os, sys
from PIL import Image
SIZES = {
    'hero-oso-cerrajero-chueca': (1200, 1200),
    'servicio-apertura-puertas': (1200, 900),
    'servicio-cambio-cerradura': (1200, 900),
    'servicio-cerrojos-antibumping': (1200, 900),
    'servicio-cierres-metalicos': (1200, 900),
    'quienes-somos-chueca': (1200, 900),
    'contacto-urgencias-chueca': (1200, 900),
    'urgencias-coche-chueca': (1200, 900),
    'error-404-oso-puerta': (1200, 900),
}
src, name = sys.argv[1], sys.argv[2]
w, h = SIZES[name]
im = Image.open(src).convert('RGB')
r = w / h
if im.width / im.height > r:
    nw = int(im.height * r); x = (im.width - nw) // 2; im = im.crop((x, 0, x + nw, im.height))
else:
    nh = int(im.width / r); y = (im.height - nh) // 2; im = im.crop((0, y, im.width, y + nh))
out = os.path.join(os.path.dirname(__file__), '..', 'assets', 'img')
im.resize((w, h), Image.LANCZOS).save(os.path.join(out, name + '.webp'), 'WEBP', quality=85, method=6)
for vw in (600, 680, 800):
    im.resize((vw, round(h * vw / w)), Image.LANCZOS).save(os.path.join(out, name + '-' + str(vw) + '.webp'), 'WEBP', quality=85, method=6)
print('ok', name)
