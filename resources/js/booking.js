document.addEventListener("DOMContentLoaded", function () {
    const checkIn = document.getElementById("checkIn");
    const checkOut = document.getElementById("checkOut");
    const nightCount = document.getElementById("nightCount");
    const roomSelections = document.getElementById("roomSelections");

    const roomData = {
        standard: {
            label: "Standard Room",
            guests: [1, 2, 3]
        },
        deluxe: {
            label: "Deluxe Room",
            guests: [1, 2, 3]
        },
        premier: {
            label: "Premier Room",
            guests: [1, 2, 3]
        },
        family: {
            label: "Family Room",
            guests: [3, 4, 5]
        },
        friends: {
            label: "Friends Room",
            guests: [3, 4, 5]
        },
        suite: {
            label: "Luxury Suite",
            guests: [1, 2, 3, 4, 5]
        }
    };

    function createGuestOptions(selectedGuest = 1) {
        const allGuests = [1, 2, 3, 4, 5];

        return allGuests.map((guest) => {
            const selected = guest === selectedGuest ? "selected" : "";
            return `<option value="${guest}" ${selected}>${guest} hun</option>`;
        }).join("");
    }

    function createRoomTypeOptionsByGuest(guestCount, selectedValue = "") {
        let options = "";

        for (const key in roomData) {
            if (roomData[key].guests.includes(Number(guestCount))) {
                const selected = key === selectedValue ? "selected" : "";
                options += `<option value="${key}" ${selected}>${roomData[key].label}</option>`;
            }
        }

        return options;
    }

    if (checkIn && checkOut && nightCount) {
        const today = new Date().toISOString().split("T")[0];
        checkIn.min = today;
        checkOut.min = today;

        function updateNightCount() {
            if (checkIn.value && checkOut.value) {
                const inDate = new Date(checkIn.value);
                const outDate = new Date(checkOut.value);
                const diff = outDate - inDate;
                const nights = diff / (1000 * 60 * 60 * 24);

                if (nights > 0) {
                    nightCount.textContent = nights + (nights === 1 ? " night" : " nights");
                } else {
                    nightCount.textContent = "Check-out must be after check-in";
                }
            }
        }

        checkIn.addEventListener("change", function () {
            if (checkIn.value) {
                checkOut.min = checkIn.value;

                if (!checkOut.value || checkOut.value <= checkIn.value) {
                    let nextDay = new Date(checkIn.value);
                    nextDay.setDate(nextDay.getDate() + 1);
                    checkOut.value = nextDay.toISOString().split("T")[0];
                }
            }
            updateNightCount();
        });

        checkOut.addEventListener("change", updateNightCount);
    }

    function getRoomCount() {
        const roomInput = document.querySelector('input[name="room"]');
        if (!roomInput) return 1;
        return parseInt(roomInput.value) || 1;
    }

    function renderRoomSelections() {
        if (!roomSelections) return;

        const roomCount = getRoomCount();
        let html = "";

        for (let i = 1; i <= roomCount; i++) {
            const defaultGuest = 1;
            const availableRooms = createRoomTypeOptionsByGuest(defaultGuest, "standard");

            html += `
                <div class="dynamic-room-block">
                    <label class="form-label booking-label">Guests for Room #${i}</label>
                    <select class="form-select booking-input guest-select mb-2" name="room_guest_${i}" data-room-index="${i}">
                        ${createGuestOptions(defaultGuest)}
                    </select>

                    <label class="form-label booking-label">Select Room #${i}</label>
                    <select class="form-select booking-input room-type-select" name="room_type_${i}" data-room-index="${i}">
                        ${availableRooms}
                    </select>
                </div>
            `;
        }

        roomSelections.innerHTML = html;
    }

    if (roomSelections) {
        roomSelections.addEventListener("change", function (e) {
            if (e.target.classList.contains("guest-select")) {
                const selectedGuest = e.target.value;
                const roomIndex = e.target.dataset.roomIndex;
                const roomTypeSelect = roomSelections.querySelector(`.room-type-select[data-room-index="${roomIndex}"]`);

                if (roomTypeSelect) {
                    roomTypeSelect.innerHTML = createRoomTypeOptionsByGuest(selectedGuest);

                    if (!roomTypeSelect.innerHTML.trim()) {
                        roomTypeSelect.innerHTML = `<option value="">No room available</option>`;
                    }
                }
            }
        });
    }

    document.querySelectorAll(".counter-box").forEach(counter => {
        const minusBtn = counter.querySelector(".minus");
        const plusBtn = counter.querySelector(".plus");
        const input = counter.querySelector(".counter-input");

        if (!minusBtn || !plusBtn || !input) return;

        const min = parseInt(counter.dataset.min) || 0;
        const max = parseInt(counter.dataset.max) || 99;

        function refreshButtons() {
            const value = parseInt(input.value) || 0;
            minusBtn.disabled = value <= min;
            plusBtn.disabled = value >= max;
        }

        minusBtn.addEventListener("click", function () {
            let value = parseInt(input.value) || 0;
            if (value > min) input.value = value - 1;
            refreshButtons();

            if (input.name === "room") {
                renderRoomSelections();
            }
        });

        plusBtn.addEventListener("click", function () {
            let value = parseInt(input.value) || 0;
            if (value < max) input.value = value + 1;
            refreshButtons();

            if (input.name === "room") {
                renderRoomSelections();
            }
        });

        refreshButtons();
    });

    renderRoomSelections();
});