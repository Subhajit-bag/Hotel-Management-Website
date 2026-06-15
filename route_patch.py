from pathlib import Path
p = Path(r'C:\Users\Client\Desktop\office\for my work\hotel_booking_and_management\hotel-website\routes\web.php')
text = p.read_text(encoding='utf-8')
old = "// 404 Page\nRoute::fallback(function () {\n    return view('404');\n})->name('404');\n"
new = "Route::get('/404', function () {\n    return view('404');\n})->name('404');\n\n// 404 Fallback for unmatched routes\nRoute::fallback(function () {\n    return view('404');\n});\n"
if old not in text:
    print('OLD BLOCK NOT FOUND')
    print(repr(old))
    print(repr(text[text.find('// 404 Page')-20:text.find('// 404 Page')+len(old)+20]))
    raise SystemExit(1)
p.write_text(text.replace(old,new), encoding='utf-8')
print('UPDATED')
