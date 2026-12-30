const mobileMenuButton = document.getElementById("mobileMenuButton");
const navigation = document.getElementById("navigation");

const bookingButtons = document.querySelectorAll("#bookingButton");
const bookingModal = document.getElementById("bookingModal");
const modalClose = document.getElementById("modalClose");

const bookingForm = document.getElementById("bookingForm");
const contactForm = document.getElementById("contactForm");

const navLinks = document.querySelectorAll(".nav-link");

async function apiRequest(endpoint, payload) {
    const response = await fetch(`api/${endpoint}.php`, {
        method: "POST",
        headers: {
            "Content-Type": "application/json",
        },
        body: JSON.stringify(payload),
    });

    const result = await response.json();

    if (!response.ok) {
        throw new Error(result.message || "Une erreur est survenue.");
    }

    return result;
}

if (mobileMenuButton && navigation) {
    mobileMenuButton.addEventListener("click", () => {
        navigation.classList.toggle("open");

        const icon = mobileMenuButton.querySelector("i");

        if (navigation.classList.contains("open")) {
            icon.classList.remove("fa-bars");
            icon.classList.add("fa-xmark");
        } else {
            icon.classList.remove("fa-xmark");
            icon.classList.add("fa-bars");
        }
    });
}

if (navLinks.length && mobileMenuButton && navigation) {
    navLinks.forEach((link) => {
        link.addEventListener("click", () => {
            navigation.classList.remove("open");

            const icon = mobileMenuButton.querySelector("i");
            icon.classList.remove("fa-xmark");
            icon.classList.add("fa-bars");
        });
    });
}

if (bookingModal && modalClose) {
    bookingButtons.forEach((button) => {
        button.addEventListener("click", (event) => {
            event.preventDefault();
            bookingModal.classList.add("show");
            document.body.style.overflow = "hidden";
        });
    });

    function closeModal() {
        bookingModal.classList.remove("show");
        document.body.style.overflow = "auto";
    }

    modalClose.addEventListener("click", closeModal);

    bookingModal.addEventListener("click", (event) => {
        if (event.target === bookingModal) {
            closeModal();
        }
    });

    document.addEventListener("keydown", (event) => {
        if (event.key === "Escape") {
            closeModal();
        }
    });
}

if (bookingForm) {
    bookingForm.addEventListener("submit", async (event) => {
        event.preventDefault();

        const payload = {
            name: document.getElementById("bookingName").value.trim(),
            email: document.getElementById("bookingEmail").value.trim(),
            animal: document.getElementById("animal").value,
        };

        if (!payload.name || !payload.email || !payload.animal) {
            alert("Veuillez remplir tous les champs.");
            return;
        }

        try {
            const result = await apiRequest("reservation", payload);
            alert(result.message);
            bookingForm.reset();
            if (bookingModal) {
                bookingModal.classList.remove("show");
                document.body.style.overflow = "auto";
            }
        } catch (error) {
            alert(error.message);
        }
    });
}

if (contactForm) {
    contactForm.addEventListener("submit", async (event) => {
        event.preventDefault();

        const payload = {
            name: document.getElementById("name").value.trim(),
            email: document.getElementById("email").value.trim(),
            message: document.getElementById("message").value.trim(),
        };

        if (!payload.name || !payload.email || !payload.message) {
            alert("Veuillez remplir tous les champs.");
            return;
        }

        try {
            const result = await apiRequest("contact", payload);
            alert(result.message);
            contactForm.reset();
        } catch (error) {
            alert(error.message);
        }
    });
}

if ("IntersectionObserver" in window) {
    const observer = new IntersectionObserver(
        (entries) => {
            entries.forEach((entry) => {
                if (entry.isIntersecting) {
                    entry.target.classList.add("visible");
                }
            });
        },
        {
            threshold: 0.15,
        }
    );

    document
        .querySelectorAll(".service-card, .stat-item, .simple-section")
        .forEach((element) => {
            element.classList.add("scroll-animation");
            observer.observe(element);
        });
}
