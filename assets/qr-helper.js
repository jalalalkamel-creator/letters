// يولّد رمز QR محلياً (بدون أي خدمة خارجية) ويعيده كرابط data: لصورة
function lettersQrDataUrl(text) {
    const qr = qrcode(0, 'M');
    qr.addData(text);
    qr.make();
    return qr.createDataURL(8, 4);
}
