<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Marmaris Tours')</title>
    <meta name="description" content="@yield('meta_description', 'Best tours in Marmaris')">
    
    @yield('hreflang')
    
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    maxWidth: {
                        '8xl': '1440px',
                        '9xl': '1600px',
                    },
                    colors: {
                        primary: {
                            50: '#eff6ff',
                            100: '#dbeafe',
                            200: '#bfdbfe',
                            300: '#93c5fd',
                            400: '#60a5fa',
                            500: '#0066CC',
                            600: '#0052a3',
                            700: '#004080',
                            800: '#003366',
                            900: '#002952',
                        },
                        secondary: {
                            500: '#F59E0B',
                            600: '#D97706',
                        }
                    },
                    fontFamily: {
                        sans: ['Inter', 'system-ui', 'sans-serif'],
                    }
                }
            }
        }
    </script>
    
    <style>
        /* Base Styles */
        * {
            font-family: 'Inter', system-ui, sans-serif;
        }
        
        /* Card Hover Effect - Subtle shadow, no gradient */
        .card-hover {
            transition: all 0.2s ease;
        }
        
        .card-hover:hover {
            transform: translateY(-4px);
            box-shadow: 0 12px 24px rgba(0, 0, 0, 0.1);
        }
        
        /* Primary Button - Solid color, no gradient */
        .btn-primary {
            background-color: #0066CC;
            color: white;
            transition: all 0.2s ease;
        }
        
        .btn-primary:hover {
            background-color: #0052a3;
        }
        
        /* Secondary Button - Orange solid */
        .btn-secondary {
            background-color: #F59E0B;
            color: white;
            transition: all 0.2s ease;
        }
        
        .btn-secondary:hover {
            background-color: #D97706;
        }
        
        /* Outline Button */
        .btn-outline {
            background-color: transparent;
            border: 2px solid #0066CC;
            color: #0066CC;
            transition: all 0.2s ease;
        }
        
        .btn-outline:hover {
            background-color: #0066CC;
            color: white;
        }
        
        /* Badge Styles */
        .badge {
            display: inline-flex;
            align-items: center;
            gap: 0.25rem;
            padding: 0.25rem 0.75rem;
            border-radius: 9999px;
            font-size: 0.75rem;
            font-weight: 600;
        }
        
        .badge-blue {
            background: #DBEAFE;
            color: #1E40AF;
        }
        
        .badge-green {
            background: #D1FAE5;
            color: #065F46;
        }
        
        .badge-orange {
            background: #FED7AA;
            color: #9A3412;
        }
        
        .badge-red {
            background: #FEE2E2;
            color: #991B1B;
        }
        
        /* Feature Icon - Solid color */
        .feature-icon {
            width: 56px;
            height: 56px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 12px;
            background-color: #0066CC;
            color: white;
            font-size: 22px;
        }
        
        /* Section Divider */
        .section-divider {
            height: 4px;
            width: 60px;
            background-color: #0066CC;
            border-radius: 2px;
        }
        
        /* Input Focus Style */
        input:focus, select:focus, textarea:focus {
            outline: none;
            border-color: #0066CC;
            box-shadow: 0 0 0 3px rgba(0, 102, 204, 0.1);
        }
        
        /* Price Tag */
        .price-tag {
            color: #0066CC;
            font-weight: 700;
        }
        
        /* Smooth Scrolling */
        html {
            scroll-behavior: smooth;
        }
    </style>
</head>
<body class="bg-white text-gray-800">
    @include('frontend.layouts.header')
    
    <main>
        @yield('content')
    </main>
    
    @include('frontend.layouts.footer')
</body>
</html>
