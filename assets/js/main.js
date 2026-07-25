/* =====================================================
   DreamStay Resort | main.js
   Handles: Room loading, animations, navigation, and price update
   ===================================================== */

// ========= 1️⃣ Load Rooms Dynamically (for rooms.html only) ========= //
document.addEventListener("DOMContentLoaded", () => {
  const roomContainer = document.querySelector(".room-gallery");

  if (roomContainer) {
    fetch("assets/data/rooms.json")
      .then(response => {
        if (!response.ok) throw new Error("Failed to load room data.");
        return response.json();
      })
      .then(rooms => {
        roomContainer.innerHTML = "";
        rooms.forEach(room => {
          const card = document.createElement("a");
          card.href = "booking.html";
          card.classList.add("room");
          card.innerHTML = `
            <img src="${room.image}" alt="${room.name}">
            <h3>${room.name}</h3>
            <p>${room.desc}</p>
            <div class="price">₹${room.price.toLocaleString()} / night</div>
          `;
          roomContainer.appendChild(card);
        });
      })
      .catch(error => {
        console.error("Error loading rooms:", error);
        roomContainer.innerHTML =
          "<p style='color:red;'>⚠️ Failed to load rooms. Please try again later.</p>";
      });
  }
});

// ========= 2️⃣ Smooth Scroll for Anchor Links ========= //
document.querySelectorAll('a[href^="#"]').forEach(anchor => {
  anchor.addEventListener("click", function (e) {
    e.preventDefault();
    const target = document.querySelector(this.getAttribute("href"));
    if (target) {
      target.scrollIntoView({ behavior: "smooth" });
    }
  });
});

// ========= 3️⃣ Highlight Active Navigation ========= //
const navLinks = document.querySelectorAll("nav ul li a");
const currentPage = window.location.pathname.split("/").pop();
navLinks.forEach(link => {
  if (link.getAttribute("href") === currentPage) {
    link.classList.add("active");
  }
});

// ========= 4️⃣ Fade-In Animation for Sections ========= //
const fadeInElements = document.querySelectorAll("section");

function revealSections() {
  fadeInElements.forEach(section => {
    const rect = section.getBoundingClientRect();
    if (rect.top < window.innerHeight - 50) {
      section.style.opacity = 1;
      section.style.transform = "translateY(0)";
    }
  });
}

fadeInElements.forEach(section => {
  section.style.opacity = 0;
  section.style.transform = "translateY(30px)";
  section.style.transition = "all 1s ease";
});

window.addEventListener("scroll", revealSections);
window.addEventListener("load", revealSections);

// ========= 5️⃣ Update Payable Amount Based on Selected Room ========= //
function updatePrice() {
  const roomType = document.getElementById("roomType")?.value;
  const checkin = document.getElementById("checkin")?.value;
  const checkout = document.getElementById("checkout")?.value;
  const guests = parseInt(document.getElementById("guests")?.value) || 1;
  const priceField = document.getElementById("price");

  if (!priceField) return;

  const prices = {
    "Deluxe Room": 3999,
    "Luxury Suite": 4999,
    "Family Room": 5499,
    "Executive Room": 4499,
    "Ocean View Room": 6999,
    "Classic Room": 3499,
  };

  if (!roomType || !prices[roomType]) {
    priceField.value = "";
    return;
  }

  let nights = 1;
  if (checkin && checkout) {
    const inDate = new Date(checkin);
    const outDate = new Date(checkout);
    const diffTime = outDate - inDate;
    if (diffTime > 0) nights = Math.ceil(diffTime / (1000 * 60 * 60 * 24));
  }

  const total = prices[roomType] * nights * guests;
  priceField.value = `₹${total.toLocaleString("en-IN")} (${guests} guest${guests > 1 ? "s" : ""}, ${nights} night${nights > 1 ? "s" : ""})`;
}
