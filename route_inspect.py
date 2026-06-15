from pathlib import Path
p = Path(r'C:\Users\Client\Desktop\office\for my work\hotel_booking_and_management\hotel-website\routes\web.php')
text = p.read_text(encoding='utf-8')
print(repr(text[-280:]))
print('---')
print(text[-280:])
