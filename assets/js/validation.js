/* =========================================================
   DreamStay Resort | validation.js
   Handles only form validation (no confirm popup)
   ========================================================= */

function validateBookingForm() {
  const name = document.getElementById("name").value.trim();
  const email = document.getElementById("email").value.trim();
  const checkin = document.getElementById("checkin").value;
  const checkout = document.getElementById("checkout").value;
  const guests = document.getElementById("guests").value;
  const roomType = document.getElementById("roomType").value;
  const response = document.getElementById("responseMessage");

  // Reset messages
  response.innerHTML = "";
  response.style.color = "";

  // Field check
  if (!name || !email || !checkin || !checkout || !guests || !roomType) {
    response.style.color = "red";
    response.innerHTML = "⚠️ Please fill in all fields before submitting.";
    return false;
  }

  // Email check
  const emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
  if (!emailPattern.test(email)) {
    response.style.color = "red";
    response.innerHTML = "❌ Please enter a valid email address.";
    return false;
  }

  // Date check
  const checkinDate = new Date(checkin);
  const checkoutDate = new Date(checkout);
  if (checkoutDate <= checkinDate) {
    response.style.color = "red";
    response.innerHTML = "❌ Check-out date must be after check-in date.";
    return false;
  }

  // Guest count check
  if (isNaN(guests) || guests < 1 || guests > 10) {
    response.style.color = "red";
    response.innerHTML = "❌ Number of guests must be between 1 and 10.";
    return false;
  }

  // Success
  response.style.color = "green";
  response.innerHTML = "✅ Booking details validated successfully!";
  return true;
}
