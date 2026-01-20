<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <style>
        body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; }
        .container { max-width: 600px; margin: 0 auto; padding: 20px; }
        .header { background: linear-gradient(135deg, #0066CC 0%, #004C99 100%); color: white; padding: 30px; text-align: center; border-radius: 10px 10px 0 0; }
        .content { background: #f9f9f9; padding: 30px; }
        .booking-details { background: white; padding: 20px; border-radius: 8px; margin: 20px 0; }
        .detail-row { display: flex; justify-content: space-between; padding: 10px 0; border-bottom: 1px solid #eee; }
        .footer { text-align: center; padding: 20px; color: #666; font-size: 12px; }
        .button { display: inline-block; background: #F59E0B; color: white; padding: 12px 30px; text-decoration: none; border-radius: 5px; margin: 20px 0; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>🎉 Rezervasyon Onayı</h1>
            <p>Marmaris Tours</p>
        </div>
        
        <div class="content">
            <h2>Sayın {{ $booking->customer_name }},</h2>
            <p>Rezervasyonunuz başarıyla alınmıştır. Detaylar aşağıdaki gibidir:</p>
            
            <div class="booking-details">
                <h3>Rezervasyon Detayları</h3>
                
                <div class="detail-row">
                    <strong>Rezervasyon No:</strong>
                    <span>#{{ $booking->id }}</span>
                </div>
                
                <div class="detail-row">
                    <strong>Tur:</strong>
                    <span>{{ $booking->tour->translations->first()->name ?? '' }}</span>
                </div>
                
                <div class="detail-row">
                    <strong>Tarih:</strong>
                    <span>{{ $booking->booking_date->format('d.m.Y') }}</span>
                </div>
                
                <div class="detail-row">
                    <strong>Yetişkin:</strong>
                    <span>{{ $booking->number_of_adults }}</span>
                </div>
                
                @if($booking->number_of_children > 0)
                <div class="detail-row">
                    <strong>Çocuk:</strong>
                    <span>{{ $booking->number_of_children }}</span>
                </div>
                @endif
                
                <div class="detail-row">
                    <strong>Toplam Tutar:</strong>
                    <span style="font-size: 18px; color: #0066CC; font-weight: bold;">{{ format_price($booking->total_price, $booking->currency) }}</span>
                </div>
            </div>
            
            <p><strong>Önemli Bilgiler:</strong></p>
            <ul>
                <li>Tur günü otel lobinizde hazır olunuz</li>
                <li>Transfer saati size SMS ile bildirilecektir</li>
                <li>Yanınızda su, güneş kremi ve şapka bulundurunuz</li>
            </ul>
            
            <center>
                <a href="{{ route('booking.confirmation', ['locale' => $locale, 'id' => $booking->id]) }}" class="button">
                    Rezervasyonu Görüntüle
                </a>
            </center>
        </div>
        
        <div class="footer">
            <p><strong>İletişim:</strong></p>
            <p>📞 +90 252 123 45 67 | 📧 info@marmaristours.com</p>
            <p>© {{ date('Y') }} Marmaris Tours. Tüm hakları saklıdır.</p>
        </div>
    </div>
</body>
</html>
