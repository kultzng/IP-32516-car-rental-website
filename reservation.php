<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Chacation Reservation</title>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap');
        
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
            background: linear-gradient(135deg, #0C2140 0%, #1a3b5c 100%);
            min-height: 100vh;
            overflow-x: hidden;
        }
        
        /* Animated background particles */
        .bg-particles {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            pointer-events: none;
            z-index: 0;
        }
        
        .particle {
            position: absolute;
            background: rgba(242, 206, 92, 0.3);
            border-radius: 50%;
            pointer-events: none;
            animation: float 6s ease-in-out infinite;
        }
        
        .particle:nth-child(1) { width: 4px; height: 4px; left: 10%; top: 20%; animation-delay: 0s; }
        .particle:nth-child(2) { width: 6px; height: 6px; left: 20%; top: 60%; animation-delay: 1s; }
        .particle:nth-child(3) { width: 3px; height: 3px; left: 30%; top: 40%; animation-delay: 2s; }
        .particle:nth-child(4) { width: 5px; height: 5px; left: 40%; top: 80%; animation-delay: 3s; }
        .particle:nth-child(5) { width: 4px; height: 4px; left: 50%; top: 30%; animation-delay: 4s; }
        .particle:nth-child(6) { width: 7px; height: 7px; left: 60%; top: 70%; animation-delay: 5s; }
        .particle:nth-child(7) { width: 3px; height: 3px; left: 70%; top: 20%; animation-delay: 0.5s; }
        .particle:nth-child(8) { width: 5px; height: 5px; left: 80%; top: 50%; animation-delay: 1.5s; }
        .particle:nth-child(9) { width: 4px; height: 4px; left: 90%; top: 80%; animation-delay: 2.5s; }
        .particle:nth-child(10) { width: 6px; height: 6px; left: 15%; top: 90%; animation-delay: 3.5s; }
        
        @keyframes float {
            0%, 100% { transform: translateY(0px) rotate(0deg); opacity: 0.5; }
            50% { transform: translateY(-20px) rotate(180deg); opacity: 1; }
        }
        
        /* Modal Overlay */
        .reservation-modal {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            display: flex;
            justify-content: center;
            align-items: center;
            z-index: 1000;
            padding: 20px;
            animation: modalFadeIn 0.5s ease-out;
        }
        
        @keyframes modalFadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }
        
        .reservation-container {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(20px);
            border-radius: 24px;
            width: 100%;
            max-width: 1100px;
            max-height: 95vh;
            overflow-y: auto;
            box-shadow: 0 25px 50px rgba(12, 33, 64, 0.25);
            border: 1px solid rgba(242, 206, 92, 0.2);
            animation: containerSlideUp 0.6s ease-out 0.2s both;
            position: relative;
        }
        
        @keyframes containerSlideUp {
            from { transform: translateY(30px); opacity: 0; }
            to { transform: translateY(0); opacity: 1; }
        }
        
        /* Progress Steps */
        .progress-steps {
            display: flex;
            justify-content: center;
            padding: 30px 20px;
            background: linear-gradient(135deg, rgba(242, 206, 92, 0.1), rgba(242, 206, 92, 0.05));
            border-radius: 24px 24px 0 0;
            position: relative;
            overflow: hidden;
        }
        
        .progress-steps::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: linear-gradient(90deg, transparent, rgba(242, 206, 92, 0.3), transparent);
            animation: shimmer 2s infinite;
        }
        
        @keyframes shimmer {
            0% { transform: translateX(-100%); }
            100% { transform: translateX(100%); }
        }
        
        .progress-step {
            display: flex;
            align-items: center;
            position: relative;
            padding: 10px 30px;
            z-index: 1;
        }
        
        .progress-step:not(:last-child)::after {
            content: '';
            position: absolute;
            right: -20px;
            top: 50%;
            transform: translateY(-50%);
            width: 40px;
            height: 2px;
            background: linear-gradient(90deg, rgba(12, 33, 64, 0.2), rgba(12, 33, 64, 0.1));
            border-radius: 1px;
        }
        
        .step-circle {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: linear-gradient(135deg, rgba(12, 33, 64, 0.1), rgba(12, 33, 64, 0.05));
            color: #0C2140;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 600;
            margin-right: 15px;
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(12, 33, 64, 0.2);
        }
        
        .progress-step.active .step-circle {
            background: linear-gradient(135deg, #F2CE5C, #e6bc4a);
            color: #0C2140;
            transform: scale(1.1);
            box-shadow: 0 8px 25px rgba(242, 206, 92, 0.4);
        }
        
        .step-label {
            font-size: 14px;
            color: #64748b;
            font-weight: 500;
            transition: all 0.3s ease;
        }
        
        .progress-step.active .step-label {
            color: #0C2140;
            font-weight: 600;
        }
        
        /* Main Content */
        .reservation-content {
            padding: 40px;
        }
        
        .reservation-title {
            font-size: 36px;
            font-weight: 700;
            background: linear-gradient(135deg, #0C2140, #F2CE5C);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            text-align: center;
            margin-bottom: 40px;
            animation: titleFadeIn 0.8s ease-out 0.4s both;
        }
        
        @keyframes titleFadeIn {
            from { opacity: 0; transform: translateY(-20px); }
            to { opacity: 1; transform: translateY(0); }
        }
        
        .reservation-layout {
            display: grid;
            grid-template-columns: 350px 1fr;
            gap: 50px;
            align-items: start;
        }
        
        /* Vehicle Info Section */
        .vehicle-info {
            background: linear-gradient(135deg, rgba(255, 255, 255, 0.9), rgba(255, 255, 255, 0.7));
            backdrop-filter: blur(10px);
            border-radius: 20px;
            padding: 25px;
            border: 1px solid rgba(242, 206, 92, 0.3);
            box-shadow: 0 15px 35px rgba(12, 33, 64, 0.1);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            animation: cardSlideIn 0.6s ease-out 0.6s both;
        }
        
        @keyframes cardSlideIn {
            from { opacity: 0; transform: translateX(-30px); }
            to { opacity: 1; transform: translateX(0); }
        }
        
        .vehicle-info:hover {
            transform: translateY(-5px);
            box-shadow: 0 20px 40px rgba(12, 33, 64, 0.15);
        }
        
        .vehicle-image {
            width: 100%;
            height: 200px;
            object-fit: cover;
            border-radius: 16px;
            margin-bottom: 20px;
            box-shadow: 0 10px 25px rgba(12, 33, 64, 0.15);
            transition: transform 0.3s ease;
        }
        
        .vehicle-image:hover {
            transform: scale(1.02);
        }
        
        .vehicle-title {
            font-size: 22px;
            font-weight: 700;
            color: #0C2140;
            margin-bottom: 8px;
        }
        
        .vehicle-subtitle {
            font-size: 14px;
            color: #64748b;
            margin-bottom: 20px;
            font-weight: 500;
        }
        
        .spec-item {
            display: flex;
            align-items: center;
            font-size: 14px;
            color: #666;
        }
        
        /* Form Section */
        .reservation-form {
            background: linear-gradient(135deg, rgba(255, 255, 255, 0.9), rgba(255, 255, 255, 0.7));
            backdrop-filter: blur(10px);
            border-radius: 20px;
            padding: 30px;
            border: 1px solid rgba(242, 206, 92, 0.3);
            box-shadow: 0 15px 35px rgba(12, 33, 64, 0.1);
            animation: formSlideIn 0.6s ease-out 0.8s both;
        }
        
        @keyframes formSlideIn {
            from { opacity: 0; transform: translateX(30px); }
            to { opacity: 1; transform: translateX(0); }
        }
        
        .form-section {
            margin-bottom: 30px;
        }
        
        .reservation-form h3 {
            font-size: 20px;
            font-weight: 600;
            color: #0C2140;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
        }
        
        .reservation-form h3::before {
            content: '';
            width: 4px;
            height: 20px;
            background: linear-gradient(135deg, #F2CE5C, #e6bc4a);
            border-radius: 2px;
            margin-right: 12px;
        }
        
        .form-row {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 20px;
            margin-bottom: 20px;
        }
        
        .form-group {
            display: flex;
            flex-direction: column;
            position: relative;
        }
        
        .form-label {
            font-size: 14px;
            color: #0C2140;
            margin-bottom: 8px;
            font-weight: 500;
            transition: color 0.3s ease;
        }
        
        .form-input {
            padding: 16px 18px;
            border: 2px solid rgba(12, 33, 64, 0.2);
            border-radius: 12px;
            font-size: 14px;
            background: rgba(255, 255, 255, 0.8);
            backdrop-filter: blur(5px);
            transition: all 0.3s ease;
            font-weight: 500;
            color: #0C2140;
        }
        
        .form-input:focus {
            outline: none;
            border-color: #F2CE5C;
            background: rgba(255, 255, 255, 0.95);
            box-shadow: 0 0 0 3px rgba(242, 206, 92, 0.2);
            transform: translateY(-2px);
        }
        
        .form-input:focus ~ .form-label {
            color: #F2CE5C;
        }
        
        .form-input[type="date"] {
            cursor: pointer;
        }
        
        /* Total Section */
        .total-section {
            background: linear-gradient(135deg, rgba(242, 206, 92, 0.1), rgba(242, 206, 92, 0.05));
            border-radius: 16px;
            padding: 20px 25px;
            margin: 25px 0;
            display: flex;
            justify-content: space-between;
            align-items: center;
            border: 1px solid rgba(242, 206, 92, 0.3);
            box-shadow: 0 8px 25px rgba(12, 33, 64, 0.08);
            transition: all 0.3s ease;
        }
        
        .total-section:hover {
            transform: translateY(-2px);
            box-shadow: 0 12px 30px rgba(12, 33, 64, 0.12);
        }
        
        .total-label {
            font-size: 18px;
            color: #0C2140;
            font-weight: 600;
        }
        
        .total-price {
            font-size: 28px;
            font-weight: 700;
            background: linear-gradient(135deg, #F2CE5C, #e6bc4a);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }
        
        /* Action Buttons */
        .action-buttons {
            display: flex;
            justify-content: center;
            gap: 15px;
            margin-top: 40px;
            padding-top: 30px;
            border-top: 1px solid rgba(12, 33, 64, 0.1);
        }
        
        .btn {
            padding: 16px 32px;
            border: none;
            border-radius: 12px;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            text-transform: none;
            position: relative;
            overflow: hidden;
        }
        
        .btn::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.2), transparent);
            transition: left 0.5s;
        }
        
        .btn:hover::before {
            left: 100%;
        }
        
        .cancel-btn {
            background: rgba(148, 163, 184, 0.1);
            color: #64748b;
            border: 2px solid rgba(148, 163, 184, 0.3);
        }
        
        .cancel-btn:hover {
            background: rgba(148, 163, 184, 0.2);
            color: #475569;
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(148, 163, 184, 0.3);
        }
        
        .back-btn {
            background: linear-gradient(135deg, #0C2140, #1a3b5c);
            color: white;
            box-shadow: 0 4px 15px rgba(12, 33, 64, 0.3);
        }
        
        .back-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(12, 33, 64, 0.4);
        }
        
        .submit-btn {
            background: linear-gradient(135deg, #F2CE5C, #e6bc4a);
            color: #0C2140;
            box-shadow: 0 4px 15px rgba(242, 206, 92, 0.3);
            position: relative;
            font-weight: 700;
        }
        
        .submit-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(242, 206, 92, 0.4);
        }

        button:disabled {
        background-color: #ccc;
        color: #666;
        cursor: not-allowed;
        opacity: 0.6;
        }

        input:disabled {
            background: #f0f0f0;
            cursor: not-allowed;
        }

        .error-message {
        color: red;
        font-size: 0.75em;
        margin-top: 2px;
        font-style: italic;
        }
        
        /* Close button */
        .close-btn {
            position: absolute;
            top: 20px;
            right: 25px;
            background: rgba(148, 163, 184, 0.1);
            border: none;
            font-size: 20px;
            color: #64748b;
            cursor: pointer;
            width: 40px;
            height: 40px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 50%;
            transition: all 0.3s ease;
            z-index: 10;
        }
        
        .close-btn:hover {
            background: rgba(239, 68, 68, 0.1);
            color: #ef4444;
            transform: rotate(90deg);
        }    
              

        

        /* Responsive */
        @media (max-width: 1024px) {
            .reservation-layout {
                grid-template-columns: 1fr;
                gap: 30px;
            }
            
            .reservation-content {
                padding: 30px;
            }
        }
        
        @media (max-width: 768px) {
            .form-row {
                grid-template-columns: 1fr;
                gap: 15px;
            }
            
            .progress-step {
                padding: 10px 15px;
            }
            
            .progress-step:not(:last-child)::after {
                width: 30px;
                right: -15px;
            }
            
            .reservation-title {
                font-size: 28px;
            }
            
            .action-buttons {
                flex-direction: column;
                align-items: center;
            }
            
            .btn {
                width: 100%;
                max-width: 300px;
            }          

        }
    </style>
</head>
<body>
    <!-- Animated background particles -->
    <div class="bg-particles">
        <div class="particle"></div>
        <div class="particle"></div>
        <div class="particle"></div>
        <div class="particle"></div>
        <div class="particle"></div>
        <div class="particle"></div>
        <div class="particle"></div>
        <div class="particle"></div>
        <div class="particle"></div>
        <div class="particle"></div>
    </div>
    
    <div class="reservation-modal">
        <div class="reservation-container">
            <button class="close-btn" onclick="window.history.back()">&times;</button>
            
            <!-- Progress Steps -->
            <div class="progress-steps">
                <div class="progress-step active">
                    <div class="step-circle">1</div>
                    <div class="step-label">Reservation</div>
                </div>
                <div class="progress-step">
                    <div class="step-circle">2</div>
                    <div class="step-label">Confirmation</div>
                </div>
            </div>

            <!-- Main Content -->
            <div class="reservation-content">
                <h1 class="reservation-title">Reservation</h1>
                <div class="reservation-layout">
                    <!-- Vehicle Info -->
                    <div class="vehicle-info" id="vehicle-info">
                        <!-- Vehicle data will be injected here -->
                    </div>

                    <!-- Reservation Form -->                    
                    <div class="reservation-form">
                        <form id="reservationForm" method="POST">
                            <h3>Rental Information</h3>
                            <div class="form-row">
                                <div class="form-group">
                                    <label class="form-label">Start Date</label>
                                    <input type="date" class="form-input" id="startDate" required>
                                    <span id="startDateError" class="error-message"></span>
                                </div>
                                <div class="form-group">
                                    <label class="form-label">End Date</label>
                                    <input type="date" class="form-input" id="endDate" required>
                                    <span id="endDateError" class="error-message"></span>
                                </div>
                                <div class="form-group">
                                    <label class="form-label">Quantity</label>
                                    <input type="number" class="form-input" id="quantity" placeholder="1" min="1" required>
                                    <span id="quantityError" class="error-message"></span>
                                </div>
                            </div>

                            <div class="total-section">
                                <span class="total-label">Total:</span>
                                <span class="total-price" id="totalPrice">$0.00</span>
                            </div>

                            <!-- User Information Section -->
                            <h3>User Information</h3>
                            <div class="form-row">
                                <div class="form-group">
                                    <label class="form-label" for="userName">Full Name *</label>
                                    <input type="text" class="form-input" id="userName" name="userName" placeholder="Your full name" required>
                                    <span id="userNameError" class="error-message"></span>
                                </div>
                                <div class="form-group">
                                    <label class="form-label" for="phoneNumber">Phone Number *</label>
                                    <input type="tel" class="form-input" id="phoneNumber" name="phoneNumber" placeholder="Your phone number" required>
                                    <span id="phoneError" class="error-message"></span>
                                </div>
                            </div>
                            <div class="form-row">
                                <div class="form-group">
                                    <label class="form-label" for="email">Email Address *</label>
                                    <input type="email" class="form-input" id="email" name="email" placeholder="your.email@example.com" required>
                                    <span id="emailError" class="error-message"></span>
                                </div>
                                <div class="form-group">
                                    <label class="form-label" for="driversLicense">Driver's License Number *</label>
                                    <input type="text" class="form-input" id="driversLicense" name="driversLicense" placeholder="Driver's license number" required>
                                    <span id="licenseError" class="error-message"></span>
                                </div>
                            </div>
                            
                            <!-- Submit Button -->
                            <div class="action-buttons">
                                <button type="button" class="btn cancel-btn" onclick="cancelReservation()">Cancel</button>
                                <button type="button" class="btn back-btn" onclick="window.history.back()">Back</button>
                                <button type="submit" class="btn submit-btn" id="submitBtn">Submit</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    
    <script src="script.js"></script>
</body>
</html>