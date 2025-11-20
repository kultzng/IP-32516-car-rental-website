<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Chacation</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap');
        
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
        }
        
        body {
            background: linear-gradient(135deg, #f8fafc 0%, #e2e8f0 100%);
            min-height: 100vh;
        }
        
        /* Header Styles */
        .header {
            display: flex;            
            align-items: center;
            padding: 20px 40px;
            background: linear-gradient(135deg, #F2CE5C 0%, #e6bc4a 100%);
            box-shadow: 0 8px 32px rgba(12, 33, 64, 0.15);
            position: sticky;
            top: 0;
            z-index: 1000;
            backdrop-filter: blur(10px);
            border-bottom: 1px solid rgba(255, 255, 255, 0.2);
        }
        
        .logo {
            display: flex;
            align-items: center;
            margin-right: 40px;
            transition: transform 0.3s ease;
        }
        
        .logo:hover {
            transform: scale(1.05);
        }
        
        .logo img {
            height: 80px;
            width: 114px;
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(12, 33, 64, 0.2);
            transition: all 0.3s ease;
        }
        
        .logo img:hover {
            box-shadow: 0 8px 25px rgba(12, 33, 64, 0.3);
        }
        
        .navigation {
            display: flex;
            gap: 35px;
            margin-right: auto;
            align-items: center;
        }
        
        .nav-item {
            color: #0C2140;
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: 8px;
            font-weight: 600;
            font-size: 14px;
            padding: 12px 16px;
            border-radius: 8px;
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }
        
        .nav-item::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.3), transparent);
            transition: left 0.5s;
        }
        
        .nav-item:hover::before {
            left: 100%;
        }
        
        .nav-item:hover {
            background: rgba(12, 33, 64, 0.1);
            transform: translateY(-2px);
        }
        
        .search-box {
            display: flex;
            align-items: center;
            position: relative;
            gap: 15px;
        }
        
        .search-box input {
            padding: 12px 20px;
            border: 2px solid rgba(12, 33, 64, 0.2);
            border-radius: 12px;
            width: 280px;
            outline: none;
            background: rgba(255, 255, 255, 0.9);
            backdrop-filter: blur(5px);
            font-size: 14px;
            font-weight: 500;
            color: #0C2140;
            transition: all 0.3s ease;
        }
        
        .search-box input:focus {
            border-color: #0C2140;
            background: rgba(255, 255, 255, 1);
            box-shadow: 0 0 0 3px rgba(12, 33, 64, 0.1);
            transform: translateY(-2px);
        }
        
        .search-box input::placeholder {
            color: rgba(12, 33, 64, 0.6);
        }
        
        .cart-icon {
            color: #0C2140;
            padding: 12px;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.2);
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        
        .cart-icon:hover {
            background: rgba(12, 33, 64, 0.1);
            transform: translateY(-2px) scale(1.1);
        }
        
        /* Dropdown Styles */
        .dropdown {
            position: relative;
            display: inline-block;
        }
        
        .dropdown-content {
            display: none;
            position: absolute;
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(20px);
            min-width: 220px;
            box-shadow: 0 15px 35px rgba(12, 33, 64, 0.15);
            z-index: 1001;
            border-radius: 12px;
            overflow: hidden;
            border: 1px solid rgba(242, 206, 92, 0.3);
            animation: dropdownFadeIn 0.3s ease-out;
        }
        
        @keyframes dropdownFadeIn {
            from { opacity: 0; transform: translateY(-10px); }
            to { opacity: 1; transform: translateY(0); }
        }
        
        .dropdown:hover .dropdown-content {
            display: block;
        }
        
        .dropdown-item {
            display: flex;
            align-items: center;
            padding: 14px 18px;
            text-decoration: none;
            color: #0C2140;
            transition: all 0.3s ease;
            font-weight: 500;
            font-size: 14px;
            position: relative;
            overflow: hidden;
        }
        
        .dropdown-item::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(242, 206, 92, 0.1), transparent);
            transition: left 0.5s;
        }
        
        .dropdown-item:hover::before {
            left: 100%;
        }
        
        .dropdown-item:hover {
            background: linear-gradient(135deg, rgba(242, 206, 92, 0.1), rgba(242, 206, 92, 0.05));
            color: #0C2140;
        }
        
        .dropdown-item img {
            width: 24px;
            margin-right: 12px;
            border-radius: 4px;
        }
        
        /* Clear Filter Button */
        .clear-filter {
            background: linear-gradient(135deg, #0C2140, #1a3b5c);
            color: white;
            border: none;
            border-radius: 8px;
            padding: 12px 20px;
            text-align: center;
            cursor: pointer;
            font-size: 14px;
            font-weight: 600;
            white-space: nowrap;
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(12, 33, 64, 0.2);
            position: relative;
            overflow: hidden;
        }
        
        .clear-filter::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.2), transparent);
            transition: left 0.5s;
        }
        
        .clear-filter:hover::before {
            left: 100%;
        }
        
        .clear-filter:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(12, 33, 64, 0.3);
        }
        
        /* Vehicle Container */
        .vehicles-section {
            padding: 50px 0;
            background: linear-gradient(135deg, #f8fafc 0%, #e2e8f0 100%);
            position: relative;
        }
        
        .vehicles-section::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 1px;
            background: linear-gradient(90deg, transparent, rgba(242, 206, 92, 0.5), transparent);
        }
        
        .container {
            max-width: 1400px;
            margin: 0 auto;
            padding: 0 30px;
        }
        
        .vehicles-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(320px, 1fr));
            gap: 30px;
            margin-top: 20px;
        }
        
        .vehicle-card {
            background: rgba(255, 255, 255, 0.9);
            backdrop-filter: blur(20px);
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 8px 32px rgba(12, 33, 64, 0.08);
            transition: all 0.4s ease;
            display: flex;
            flex-direction: column;
            border: 1px solid rgba(242, 206, 92, 0.2);
            position: relative;
            animation: cardFadeIn 0.6s ease-out;
        }
        
        @keyframes cardFadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }
        
        .vehicle-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: linear-gradient(90deg, #F2CE5C, #e6bc4a);
            opacity: 0;
            transition: opacity 0.3s ease;
        }
        
        .vehicle-card:hover::before {
            opacity: 1;
        }
        
        .vehicle-card:hover {
            transform: translateY(-10px) scale(1.02);
            box-shadow: 0 20px 50px rgba(12, 33, 64, 0.15);
        }
        
        .vehicle-card img {
            width: 100%;
            height: 240px;
            object-fit: cover;
            object-position: center;
            display: block;
            transition: transform 0.4s ease;
        }
        
        .vehicle-card:hover img {
            transform: scale(1.05);
        }
        
        .vehicle-content {
            padding: 25px;
            flex-grow: 1;
            display: flex;
            flex-direction: column;
        }
        
        .vehicle-card h3 {
            font-size: 22px;
            font-weight: 700;
            margin-bottom: 12px;
            color: #0C2140;
            line-height: 1.3;
        }
        
        .vehicle-card p {
            margin: 10px 0;
            font-size: 14px;
            color: #64748b;
            line-height: 1.5;
            font-weight: 500;
        }
        
        .vehicle-card p strong {
            color: #0C2140;
            font-weight: 600;
        }
        
        .vehicle-footer {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-top: auto;
            padding-top: 20px;
            border-top: 1px solid rgba(242, 206, 92, 0.2);
        }
        
        .vehicle-description {
            color: #64748b;
            font-style: italic;
            font-size: 13px;
            margin: 0;
            flex-grow: 1;
            font-weight: 500;
        }
        
        .reserve-btn {
            background: linear-gradient(135deg, #F2CE5C, #e6bc4a);
            color: #0C2140;
            border: none;
            padding: 12px 20px;
            text-align: center;
            font-weight: 700;
            border-radius: 10px;
            cursor: pointer;
            transition: all 0.3s ease;
            font-size: 13px;
            white-space: nowrap;
            margin-left: 15px;
            box-shadow: 0 4px 15px rgba(242, 206, 92, 0.3);
            position: relative;
            overflow: hidden;
        }
        
        .reserve-btn::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.3), transparent);
            transition: left 0.5s;
        }
        
        .reserve-btn:hover::before {
            left: 100%;
        }
        
        .reserve-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(242, 206, 92, 0.4);
        }

        button:disabled {
        background-color: #ccc;
        color: #666;
        cursor: not-allowed;
        opacity: 0.6;
        }

        
        /* Special styling for price */
        .vehicle-price {
            font-size: 28px !important;
            background: linear-gradient(135deg, #F2CE5C, #e6bc4a) !important;
            -webkit-background-clip: text !important;
            -webkit-text-fill-color: transparent !important;
            font-weight: 800 !important;
            margin-top: 15px !important;
            display: block;
        }

        /* Suggestion box */
        .suggestion-box {
            position: absolute;
            top: 100%;
            left: 0;
            right: 0;
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(20px);
            border: 2px solid rgba(12, 33, 64, 0.1);
            border-radius: 12px;
            max-height: 350px;
            width: 280px;
            overflow-y: auto;
            z-index: 1000;
            box-shadow: 0 15px 35px rgba(12, 33, 64, 0.15);
            animation: suggestionFadeIn 0.3s ease-out;
        }
        
        @keyframes suggestionFadeIn {
            from { opacity: 0; transform: translateY(-10px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .suggestion-group {
            padding: 12px;
            border-bottom: 1px solid rgba(242, 206, 92, 0.2);
        }
        
        .suggestion-group:last-child {
            border-bottom: none;
        }

        .suggestion-group h4 {
            margin: 0 0 8px 0;
            font-size: 14px;
            color: #0C2140;
            font-weight: 600;
        }

        .suggestion-item {
            padding: 8px 12px;
            cursor: pointer;
            border-radius: 6px;
            transition: all 0.3s ease;
            font-weight: 500;
            color: #64748b;
            font-size: 13px;
        }

        .suggestion-item:hover {
            background: linear-gradient(135deg, rgba(242, 206, 92, 0.1), rgba(242, 206, 92, 0.05));
            color: #0C2140;
            transform: translateX(5px);
        }
        
        /* Responsive Design */
        @media (max-width: 1024px) {
            .header {
                padding: 15px 25px;
            }
            
            .navigation {
                gap: 20px;
            }
            
            .search-box input {
                width: 200px;
            }
            
            .vehicles-grid {
                grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
                gap: 25px;
            }
        }
        
        @media (max-width: 768px) {
            .header {
                flex-wrap: wrap;
                gap: 15px;
            }
            
            .navigation {
                order: 3;
                width: 100%;
                justify-content: center;
                margin-right: 0;
                margin-top: 15px;
                padding-top: 15px;
                border-top: 1px solid rgba(12, 33, 64, 0.1);
            }
            
            .search-box {
                margin-left: auto;
            }
            
            .search-box input {
                width: 180px;
            }
            
            .vehicles-grid {
                grid-template-columns: 1fr;
                gap: 20px;
            }
            
            .container {
                padding: 0 20px;
            }
        }
        
        /* Loading Animation */
        .loading {
            display: flex;
            justify-content: center;
            align-items: center;
            height: 200px;
        }
        
        .spinner {
            width: 40px;
            height: 40px;
            border: 4px solid rgba(242, 206, 92, 0.3);
            border-top: 4px solid #F2CE5C;
            border-radius: 50%;
            animation: spin 1s linear infinite;
        }
        
        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }
    </style>
</head>
<body>
    <header class="header">
        <div class="logo">            
             <a href="index.php">
                <img src="images/logo.jpg" alt="Chacation Logo">
             </a>
        </div>
        
        <div class="navigation">
            <div class="dropdown">
                <a href="#" class="nav-item">VEHICLES TYPES
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" viewBox="0 0 16 16">
                        <path d="M7.247 11.14 2.451 5.658C1.885 5.013 2.345 4 3.204 4h9.592a1 1 0 0 1 .753 1.659l-4.796 5.48a1 1 0 0 1-1.506 0z"/>
                    </svg>
                </a>
                <div class="dropdown-content types">
                    <!-- Filled dynamically -->
                </div>
            </div>
            <div class="dropdown">
                <a href="#" class="nav-item">BRANDS
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" viewBox="0 0 16 16">
                        <path d="M7.247 11.14 2.451 5.658C1.885 5.013 2.345 4 3.204 4h9.592a1 1 0 0 1 .753 1.659l-4.796 5.48a1 1 0 0 1-1.506 0z"/>
                    </svg>
                </a>
                <div class="dropdown-content brands">
                    <!-- Filled dynamically -->
                </div>
            </div> 
            <!--clear filter button-->
            <button class="clear-filter" id="clear-filter">Clear Filter</button>
        </div>
        <div class="search-box">
            <input type="text" placeholder="What are you looking for?">
            <div class="suggestion-box" style="display: none;">
                <!-- Suggestions will be populated here -->
            </div>
            <a href="reservation.php" class="cart-icon"> <!-- link to reservation page -->
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="currentColor" viewBox="0 0 16 16">
                    <path d="M0 1.5A.5.5 0 0 1 .5 1H2a.5.5 0 0 1 .485.379L2.89 3H14.5a.5.5 0 0 1 .491.592l-1.5 8A.5.5 0 0 1 13 12H4a.5.5 0 0 1-.491-.408L2.01 3.607 1.61 2H.5a.5.5 0 0 1-.5-.5zM3.102 4l1.313 7h8.17l1.313-7H3.102zM5 12a2 2 0 1 0 0 4 2 2 0 0 0 0-4zm7 0a2 2 0 1 0 0 4 2 2 0 0 0 0-4zm-7 1a1 1 0 1 1 0 2 1 1 0 0 1 0-2zm7 0a1 1 0 1 1 0 2 1 1 0 0 1 0-2z"/>
                </svg>
            </a>
        </div>
    </header>    

    <!-- Vehicles Section -->
    <section class="vehicles-section">
        <div class="container">            
          <div class="vehicles-grid" id="vehicles-container">
            <!-- JS will load vehicles cards here -->
          </div>
        </div>        
    </section>
    
   <script src="script.js"></script>

</body>
</html>