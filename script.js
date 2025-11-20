console.log("Script file loaded");

document.addEventListener("DOMContentLoaded", function () {
    console.log("DOM loaded");

    // Only run vehicle list logic if we are on index.php
    if (document.getElementById("vehicles-container")) {
        console.log("Setting up vehicle listing page");
        setupVehicleListing();
    }

    // Only run reservation page logic if we are on reservation.php
    if (document.getElementById("vehicle-info")) {
        console.log("Setting up reservation page");
        setupReservationPage();
    }
});

let selectedType = null;
let selectedBrand = null;
let currentSearch = null;

function setupVehicleListing() {
    loadVehicles();

    // Fetch and populate filters
    fetch('get-filters.php')
        .then(res => res.json())
        .then(data => {
            populateDropdown('.dropdown-content.types', data.types, 'types');
            populateDropdown('.dropdown-content.brands', data.brands, 'brands');
        })
        .catch(err => {
            console.error('Error fetching filter data:', err);
        });

    document.getElementById("clear-filter").addEventListener("click", function () {
        selectedType = null;
        selectedBrand = null;
        loadVehicles();
    });

    const searchInput = document.querySelector('.search-box input');
    const suggestionBox = document.createElement('div');
    suggestionBox.classList.add('suggestion-box');
    searchInput.parentNode.appendChild(suggestionBox);

    searchInput.addEventListener('keydown', function (e) {
        if (e.key === 'Enter') {
            const keyword = e.target.value.trim();
            currentSearch = keyword !== '' ? keyword : null;
            e.target.value = '';

            if (selectedType && !selectedBrand) {
                loadVehicles(selectedType, null, currentSearch);
            } else if (selectedBrand && !selectedType) {
                loadVehicles(null, selectedBrand, currentSearch);
            } else {
                loadVehicles(null, null, currentSearch);
            }
        }
    });

    searchInput.addEventListener('input', function () {
        const query = this.value.trim();
        if (query.length === 0) {
            suggestionBox.innerHTML = '';
            suggestionBox.style.display = 'none';
            return;
        }

        fetch(`search-suggestions.php?q=${encodeURIComponent(query)}`)
            .then(res => res.json())
            .then(data => {
                suggestionBox.innerHTML = '';
                suggestionBox.style.display = 'block';

                let hasSuggestions = false;

                Object.entries(data).forEach(([groupName, items]) => {
                    if (items.length > 0) {
                        hasSuggestions = true;
                        const group = document.createElement('div');
                        group.classList.add('suggestion-group');

                        const title = document.createElement('h4');
                        title.textContent = groupName.charAt(0).toUpperCase() + groupName.slice(1);
                        group.appendChild(title);

                        items.forEach(item => {
                            const div = document.createElement('div');
                            div.classList.add('suggestion-item');
                            div.textContent = item;
                            div.addEventListener('click', function () {
                                searchInput.value = item;
                                suggestionBox.innerHTML = '';
                                suggestionBox.style.display = 'none';
                                currentSearch = item;
                                loadVehicles(null, null, currentSearch);
                            });
                            group.appendChild(div);
                        });

                        suggestionBox.appendChild(group);
                    }
                });

                if (!hasSuggestions) {
                    suggestionBox.style.display = 'none';
                }
            })
            .catch(err => {
                console.error('Error fetching suggestions:', err);
            });
    });

    document.addEventListener('click', function (e) {
        if (!suggestionBox.contains(e.target) && e.target !== searchInput) {
            suggestionBox.style.display = 'none';
        }
    });
}

function populateDropdown(selector, items, filterType) {
    const container = document.querySelector(selector);
    container.innerHTML = '';

    items.forEach(item => {
        const a = document.createElement('a');
        a.href = '#';
        a.className = 'dropdown-item';
        a.textContent = item;

        a.addEventListener('click', (e) => {
            e.preventDefault();
            if (filterType === 'types') {
                selectedType = item;
            } else if (filterType === 'brands') {
                selectedBrand = item;
            }

            if (currentSearch) {
                if (filterType === 'types') {
                    loadVehicles(selectedType, null, currentSearch);
                } else {
                    loadVehicles(null, selectedBrand, currentSearch);
                }
            } else {
                if (filterType === 'types') {
                    selectedBrand = null;
                    loadVehicles(selectedType, null);
                } else {
                    selectedType = null;
                    loadVehicles(null, selectedBrand);
                }
            }
        });

        container.appendChild(a);
    });
}

function loadVehicles(types = null, brands = null, search = null) {
    let url = 'get-vehicles.php';
    const params = [];
    if (types) params.push(`types=${encodeURIComponent(types)}`);
    if (brands) params.push(`brands=${encodeURIComponent(brands)}`);
    if (search) params.push(`search=${encodeURIComponent(search)}`);
    if (params.length) url += '?' + params.join('&');

    console.log(`Loading: ${url}`);
    fetch(url)
        .then(res => res.json())
        .then(data => {
            displayVehicles(data);
        })
        .catch(err => {
            console.error('Error fetching vehicle data:', err);
        });
}

function displayVehicles(data) {
    const container = document.getElementById("vehicles-container");
    container.innerHTML = '';

    if (!Array.isArray(data) || data.length === 0) {
        container.innerHTML = "<p>No vehicles found.</p>";
        return;
    }

    data.forEach(vehicle => {
        const card = createVehicleCard(vehicle);
        container.appendChild(card);
    });
}

function createVehicleCard(vehicle) {
    const card = document.createElement("div");
    card.classList.add("vehicle-card");

    card.innerHTML = `
        <img src="${vehicle.image_url}" alt="${vehicle.model}" />
        <div class="vehicle-content">
            <h3>${vehicle.brands} ${vehicle.model}</h3>
            <p><strong>Type:</strong> ${vehicle.types}</p>
            <p><strong>Mileage:</strong> ${vehicle.mileage} km</p>
            <p><strong>Seats:</strong> ${vehicle.seats}</p>
            <p><strong>Power:</strong> ${vehicle.power}</p>
            <p class="vehicle-price"><strong>Price:</strong> $${vehicle.price_per_day}/day</p>
            <div class="vehicle-footer">
                <span class="vehicle-description">${vehicle.description}</span>                   
                <button class="reserve-btn" ${vehicle.availability == 0 ? 'disabled' : ''}>Reserve</button>  
            </div>
        </div>
    `;

    card.querySelector(".reserve-btn").addEventListener("click", () => {
        handleCarClick(vehicle);
    });

    return card;
}

function handleCarClick(vehicle) {
    console.log("Vehicle selected:", vehicle);
    console.log("VIN:", vehicle.VIN);

    // Store VIN in session storage first
    if (!vehicle.VIN) {
        console.error("No VIN found in vehicle data!");
        return;
    }
    sessionStorage.setItem("selectedVIN", vehicle.VIN);
    
    const selectedVehicle = {
        type: vehicle.types,
        mileage: vehicle.mileage,
        seats: vehicle.seats,
        power: vehicle.power,
        availability: vehicle.availability,
        price_per_day: vehicle.price_per_day,
        image: vehicle.image_url || "default-image.jpg",
        name: `${vehicle.brands} ${vehicle.model}`,
        description: vehicle.description || "No description available.",
        VIN: vehicle.VIN
    };

    sessionStorage.setItem("selectedVehicle", JSON.stringify(selectedVehicle));
    console.log("Stored in session:", {
        VIN: sessionStorage.getItem("selectedVIN"),
        vehicle: JSON.parse(sessionStorage.getItem("selectedVehicle"))
    });
    
    window.location.href = "reservation.php";
}

// Add this new function after handleCarClick
async function checkAvailability(VIN) {
    try {
        const response = await fetch(`check-availability.php?VIN=${VIN}`);
        const data = await response.json();
        
        if (!data.success) {
            throw new Error(data.message);
        }
        
        return data.availability;
    } catch (error) {
        console.error('Error checking availability:', error);
        throw error;
    }
}

// Reservation page logic
function setupReservationPage() {
    console.log("Inside setupReservationPage");
    
    // Get all the form elements
    const reservationForm = document.getElementById('reservationForm');
    console.log("Reservation form found:", !!reservationForm);
    
    const vehicle = JSON.parse(sessionStorage.getItem("selectedVehicle"));
    console.log("Selected vehicle:", vehicle);
    
    const vehicleInfoDiv = document.getElementById("vehicle-info");
    const totalPriceEl = document.getElementById("totalPrice");    
    const quantityInput = document.getElementById("quantity");
    const startDateInput = document.getElementById("startDate");
    const endDateInput = document.getElementById("endDate");
    const userName = document.getElementById("userName");
    const email = document.getElementById("email");
    const phoneNumber = document.getElementById("phoneNumber");
    const driversLicense = document.getElementById("driversLicense");
    const submitBtn = document.querySelector(".submit-btn");
    const startDateError = document.getElementById("startDateError");
    const endDateError = document.getElementById("endDateError");
    const quantityError = document.getElementById("quantityError");
    const userNameError = document.getElementById("userNameError");
    const emailError = document.getElementById("emailError");
    const phoneError = document.getElementById("phoneError");
    const licenseError = document.getElementById("licenseError");
    submitBtn.disabled = true; // default: disabled

    const inputs = [
    document.getElementById("startDate"),
    document.getElementById("endDate"),
    document.getElementById("quantity"),
    document.getElementById("userName"),
    document.getElementById("email"),
    document.getElementById("phoneNumber"),
    document.getElementById("driversLicense")
    ];

    inputs.forEach(input => {
        input.addEventListener("input", () => {
        sessionStorage.setItem(input.id, input.value);
        validateForm();
        });
    });

    // Check real-time availability when page loads
    if (vehicle && vehicle.VIN) {
        checkAvailability(vehicle.VIN)
            .then(availability => {
                // Update the stored vehicle data with current availability
                vehicle.availability = availability;
                sessionStorage.setItem("selectedVehicle", JSON.stringify(vehicle));
                
                // Update the display
                const availabilityElement = vehicleInfoDiv.querySelector('.spec-item:last-child');
                if (availabilityElement) {
                    availabilityElement.textContent = ` Availability: ${availability}`;
                }
                
                // If no cars available, disable the form
                if (availability === 0) {
                    inputs.forEach(input => input.disabled = true);
                    submitBtn.disabled = true;
                    alert("Sorry, this vehicle is no longer available. Please choose another one.");
                    window.location.href = "index.php";
                }
                
                // Validate form to update quantity validation
                validateForm();
            })
            .catch(error => {
                console.error("Error checking availability:", error);
                alert("Error checking vehicle availability. Please try again later.");
            });
    }

    if (!vehicle) {
        vehicleInfoDiv.innerHTML = "<p>No vehicle selected. <br> Please choose one.</p>";
        //disable all inputs
        inputs.forEach(input => {
            input.disabled = true;
        });
        totalPriceEl.textContent = "$0.00";
        return;
    }

    vehicleInfoDiv.innerHTML = `     
        <img src="${vehicle.image}" alt="${vehicle.name}" style="width: 250px; height: auto; border-radius: 8px; margin-bottom: 10px;">
        <h3 class="vehicle-title">${vehicle.name}</h3>
        <p class="vehicle-subtitle">${vehicle.description}</p>
        <p class="spec-item">🚗 type: ${vehicle.type}</p>
        <p class="spec-item">👥 seats: ${vehicle.seats}</p>
        <p class="spec-item">⚡power: ${vehicle.power}</p>
        <p class="spec-item">🛣️ mileage: ${vehicle.mileage} km</p>        
        <p class="spec-item">💰price: $${vehicle.price_per_day}</p>
        <p class="spec-item"> Availability: ${vehicle.availability}</p>
    `;

    // Restore saved inputs from sessionStorage or set default values
    quantityInput.value = sessionStorage.getItem("quantity") || 1;
    startDateInput.value = sessionStorage.getItem("startDate") || "";
    endDateInput.value = sessionStorage.getItem("endDate") || "";
    userName.value = sessionStorage.getItem("userName") || "";
    email.value = sessionStorage.getItem("email") || "";
    phoneNumber.value = sessionStorage.getItem("phoneNumber") || "";
    driversLicense.value = sessionStorage.getItem("driversLicense") || "";
    
    // ======= VALIDATION & LIVE FEEDBACK =======
    function validateForm() {
        console.log("Running form validation...");
        let isValid = true;

        // Start date validation
        if (startDateInput.value === "") {
            startDateError.textContent = "Start date is required.";
            isValid = false;
            console.log("Start date validation failed");
        } else {
            startDateError.textContent = "";
        }

        // End date validation
        if (endDateInput.value === "") {
            endDateError.textContent = "End date is required.";
            isValid = false;
            console.log("End date validation failed");
        } else if (new Date(endDateInput.value) <= new Date(startDateInput.value)) {
            endDateError.textContent = "End date must be after start date.";
            isValid = false;
            console.log("End date must be after start date");
        } else {
            endDateError.textContent = "";
        }

        // Quantity validation
        const quantityVal = parseInt(quantityInput.value);
        const vehicle = JSON.parse(sessionStorage.getItem("selectedVehicle"));
        if (isNaN(quantityVal) || quantityVal < 1) {
            quantityError.textContent = "Quantity must be at least 1.";
            isValid = false;
            console.log("Quantity validation failed - less than 1");
        } else if (vehicle && quantityVal > vehicle.availability) {
            quantityError.textContent = `Quantity cannot exceed available vehicles (${vehicle.availability}).`;
            isValid = false;
            console.log("Quantity validation failed - exceeds availability");
        } else {
            quantityError.textContent = "";
        }

        // User Name validation
        if (userName.value.trim().length < 2) {
            userNameError.textContent = "Full name must be at least 2 characters.";
            isValid = false;
            console.log("Username validation failed");
        } else {
            userNameError.textContent = "";
        }

        // Validate phone (AU numbers start with 04 and have 10 digits)
        if (!/^04\d{8}$/.test(phoneNumber.value.trim())) {
            phoneError.textContent = "Phone number must be valid Australian mobile number (e.g., 04xxxxxxxx).";
            isValid = false;
            console.log("Phone validation failed");
        } else {
            phoneError.textContent = "";
        }

        // Email validation
        if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email.value.trim())) {
            emailError.textContent = "Please enter a valid email.";
            isValid = false;
            console.log("Email validation failed");
        } else {
            emailError.textContent = "";
        }

        // Driver's license validation
        if (driversLicense.value.trim().length <= 4) {
            licenseError.textContent = "Driver's license number must be more than 4 characters.";
            isValid = false;
            console.log("License validation failed");
        } else {
            licenseError.textContent = "";
        }

        // Check if VIN exists in sessionStorage
        const hasVIN = !!sessionStorage.getItem("selectedVIN");
        if (!hasVIN) {
            console.log("No VIN found in sessionStorage");
            isValid = false;
        }

        console.log("Form validation result:", isValid);
        submitBtn.disabled = !isValid;

        // Only calculate total if form is valid
        if (isValid) {
            calculateTotal();
        }

        return isValid;
    }

    // Calculate
    function calculateTotal() {
        const start = startDateInput.value;
        const end = endDateInput.value;
        const quantity = parseInt(quantityInput.value) || 1;
        

        if (!start || !end) {
            // Show 1-day price if no date selected
            totalPriceEl.textContent = `$${(1 * parseFloat(vehicle.price_per_day)).toFixed(2)}`;
            return;
        }

        const startDate = new Date(start);
        const endDate = new Date(end);
        const days = Math.ceil((endDate - startDate) / (1000 * 60 * 60 * 24));

        if (days > 0) {
            const total = days * quantity * parseFloat(vehicle.price_per_day);
            totalPriceEl.textContent = `$${total.toFixed(2)}`;
        } else {
            totalPriceEl.textContent = `$${(1 * parseFloat(vehicle.price_per_day)).toFixed(2)}`;
        }
    }

    // Save inputs to sessionStorage on change
    startDateInput.addEventListener("change", () => {
        sessionStorage.setItem("startDate", startDateInput.value);
        validateForm();
        calculateTotal();
    });

    endDateInput.addEventListener("change", () => {
        sessionStorage.setItem("endDate", endDateInput.value);
        validateForm();
        calculateTotal();
    });

    quantityInput.addEventListener("input", () => {
        sessionStorage.setItem("quantity", quantityInput.value);
        validateForm();
        calculateTotal();
    });
    userName.addEventListener("input", () => {
        sessionStorage.setItem("userName", userName.value);
        validateForm();
    }
    );
    email.addEventListener("input", () => {
        sessionStorage.setItem("email", email.value);
        validateForm();
    }
    );
    phoneNumber.addEventListener("input", () => {
        sessionStorage.setItem("phoneNumber", phoneNumber.value);
        validateForm();
    }
    );
    driversLicense.addEventListener("input", () => {
        sessionStorage.setItem("driversLicense", driversLicense.value);
        validateForm();
    }
    );

    // Vaidate
    validateForm();
    // Calculate total initially on page load (to show correct total)
    calculateTotal();

    // Add form submission handler
    if (reservationForm) {
        console.log("Adding submit event listener to form");
        
        reservationForm.addEventListener('submit', async function(e) {
            console.log("Form submit event triggered");
            e.preventDefault();

            const storedVIN = sessionStorage.getItem("selectedVIN");
            
            try {
                // Check availability one final time before submitting
                const currentAvailability = await checkAvailability(storedVIN);
                const requestedQuantity = parseInt(quantityInput.value);
                
                if (currentAvailability < requestedQuantity) {
                    alert(`Sorry, only ${currentAvailability} vehicle(s) are currently available. Please adjust your quantity.`);
                    // Update the stored vehicle data
                    const vehicle = JSON.parse(sessionStorage.getItem("selectedVehicle"));
                    vehicle.availability = currentAvailability;
                    sessionStorage.setItem("selectedVehicle", JSON.stringify(vehicle));
                    // Update the display
                    const availabilityElement = vehicleInfoDiv.querySelector('.spec-item:last-child');
                    if (availabilityElement) {
                        availabilityElement.textContent = ` Availability: ${currentAvailability}`;
                    }
                    validateForm();
                    return;
                }

                // Get form data
                const formData = {
                    userName: userName.value,
                    phoneNumber: phoneNumber.value,
                    email: email.value,
                    driversLicense: driversLicense.value,
                    startDate: startDateInput.value,
                    endDate: endDateInput.value,
                    totalPrice: parseFloat(totalPriceEl.textContent.replace('$', '')),
                    quantity: parseInt(quantityInput.value),
                    VIN: storedVIN
                };

                console.log("Sending form data:", formData);

                const response = await fetch('submit-reservation.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify(formData)
                });

                console.log("Raw response:", response);
                const result = await response.json();
                console.log("Parsed response:", result);

                if (result.success) {
                    // Show success message with confirmation link
                    const reservationContent = document.querySelector('.reservation-content');
                    reservationContent.innerHTML = `
                        <div style="text-align: center; padding: 40px;">
                            <h2 style="color: #10B981; margin-bottom: 20px;">Reservation Submitted Successfully!</h2>
                            <p style="color: #64748B; margin-bottom: 30px;">
                                Your order has been created. To complete your reservation, please click the confirmation link below:
                            </p>
                            <div style="margin: 30px 0; padding: 20px; background: rgba(16, 185, 129, 0.1); border-radius: 12px;">
                                <a href="${result.confirmationLink}" class="btn submit-btn" style="display: inline-block; text-decoration: none; margin: 10px;">
                                    Click here to confirm your reservation
                                </a>
                            </div>
                            <p style="color: #64748B; font-size: 0.9em;">
                                Note: Your reservation will not be confirmed and the vehicle will not be reserved until you click the confirmation link.
                            </p>
                        </div>
                    `;

                    // Update progress steps
                    document.querySelector('.progress-step:first-child').classList.remove('active');
                    document.querySelector('.progress-step:last-child').classList.add('active');

                    // Clear session storage
                    sessionStorage.removeItem("selectedVehicle");
                    sessionStorage.removeItem("startDate");
                    sessionStorage.removeItem("endDate");
                    sessionStorage.removeItem("quantity");
                    sessionStorage.removeItem("userName");
                    sessionStorage.removeItem("email");
                    sessionStorage.removeItem("phoneNumber");
                    sessionStorage.removeItem("driversLicense");
                } else {
                    alert('Error: ' + result.message);
                }
            } catch (error) {
                console.error("Error during form submission:", error);
                alert('An error occurred while submitting the reservation. Please try again.');
            }
        });
    } else {
        console.error("Could not find reservation form!");
    }
}


function cancelReservation() {
    if (confirm("Are you sure you want to cancel this reservation?")) {
        // Clear form inputs
        document.getElementById("startDate").value = "";
        document.getElementById("endDate").value = "";
        document.getElementById("quantity").value = 1;
        document.getElementById("totalPrice").textContent = "$0.00";
        document.getElementById("userName").value = "";
        document.getElementById("email").value = "";
        document.getElementById("phoneNumber").value = "";
        document.getElementById("driversLicense").value = "";

        // Remove selected vehicle data and form data from sessionStorage
        sessionStorage.removeItem("selectedVehicle");
        sessionStorage.removeItem("startDate");
        sessionStorage.removeItem("endDate");
        sessionStorage.removeItem("quantity");
        sessionStorage.removeItem("userName");
        sessionStorage.removeItem("email");
        sessionStorage.removeItem("phoneNumber");
        sessionStorage.removeItem("driversLicense");

        // Redirect to homepage
        window.location.href = "index.php";
    }
}

console.log("Script file finished loading");


