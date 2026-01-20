<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <style>
        body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; }
        .container { max-width: 600px; margin: 0 auto; padding: 20px; }
        .header { background: #dc2626; color: white; padding: 30px; text-align: center; border-radius: 10px 10px 0 0; }
        .content { background: #f9f9f9; padding: 30px; }
        .booking-details { background: white; padding: 20px; border-radius: 8px; margin: 20px 0; }
        .detail-row { padding: 8px 0; border-bottom: 1px solid #eee; }
        .button { display: inline-block; background: #0066CC; color: white; padding: 12px 30px; text-decoration: none; border-radius: 5px; margin: 20px 0; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>🔔 Yeni Rezervasyon!</h1>
            <p>Admin Bildirimi</p>
        </div>
        
        <div class="content">
            <h2>Yeni bir rezervasyon alındı</h2>
            <p>Rezervasyon detayları aşağıdaki gibidir:</p>
            
            <div class="booking-details">
                <div class="detail-row">
                    <strong>Rezervasyon No:</strong> #{{ $booking->id }}
                </div>
                
                <div class="detail-row">
                    <strong>Müşteri:</strong> {{ $booking->customer_name }}
                </div>
                
                <div class="detail-row">
                    <strong>Email:</strong> {{ $booking->customer_email }}
                </div>
                
                <div class="detail-row">
                    <strong>Telefon:</strong> {{ $booking->customer_phone }}
                </div>
                
                <div class="detail-row">
                    <strong>Tur:</strong> {{ $booking->tour->translations->first()->name ?? '' }}
                </div>
                
                <div class="detail-row">
                    <strong>Tarih:</strong> {{ $booking->booking_date->format('d.m.Y') }}
                </div>
                
                <div class="detail-row">
                    <strong>Kişi Sayısı:</strong> {{ $booking->number_of_adults }} Yetişkin, {{ $booking->number_of_children }} Çocuk
                </div>
                
                @if($booking->hotel_name)
                <div class="detail-row">
                    <strong>Otel:</strong> {{ $booking->hotel_name }}
                </div>
                @endif
                
                <div class="detail-row">
                    <strong>Toplam Tutar:</strong> <span style="font-size: 18px; color: #dc2626; font-weight: bold;">{{ format_price($booking->total_price, $booking->currency) }}</span>
                </div>
                
                @if($booking->notes)
                <div class="detail-row">
                    <strong>Notlar:</strong><br>{{ $booking->notes }}
                </div>
                @endif
            </div>
            
            <center>
                <a href="{{ url('/admin/bookings/' . $booking->id) }}" class="button">
                    Admin Panelde Görüntüle
                </a>
            </center>
        </div>
    </div>
</body>
</html>
