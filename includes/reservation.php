<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once 'db/RoomsDao.php';
require_once 'db/Rooms.php';

use db\RoomsDao;

$roomDao = new RoomsDao();
$rooms = $roomDao->getRooms();
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Réservation - Hotel Neptune</title>
    <link rel="icon" href="../public/image/logo_Neptune.png" type="png" alt="Icone Hotel Neptune">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
    <link rel="stylesheet" href="../public/css/index.css">
</head>
<body class="body">
<header class="header">
    <img src="../public/image/logo_Neptune.png" alt="Hotel Neptune Logo" class="logo">
    <h1 class="title">Réservation</h1>
    <nav class="nav">
        <ul class="nav-list">
            <li class="nav-item"><a href="../public/index.php" class="nav-link">Accueil</a></li>
            <li class="nav-item"><a href="rooms.php" class="nav-link">Chambres</a></li>
            <li class="nav-item"><a href="../public/about.php" class="nav-link">À propos de nous</a></li>
            <?php if (isset($_SESSION['user_id'])): ?>
                <li class="nav-item"><a href="../includes/profile.php" class="nav-link">Profile</a></li>
            <?php else: ?>
                <li class="nav-item"><a href="../includes/login.php" class="nav-link">Connexion</a></li>
                <li class="nav-item"><a href="../includes/register.php" class="nav-link">Inscription</a></li>
            <?php endif; ?>
        </ul>
    </nav>
</header>
<main class="main">
    <div id="error-message" class="error-message" style="display: none;"></div>
    <h2 class="subtitle">Réservez votre séjour</h2>
    <div class="reservation-container">
        <form class="reservation-form" action="process_reservation.php" method="POST">
            <div class="form-row-res">
                <div class="form-res">
                    <label for="date-range">Durée du séjour:</label>
                    <div id="calendar-container">
                        <div id="selected-days" class="selected-days"></div>
                        <input type="text" id="date-range" name="date-range" class="input-field" required>
                    </div>
                </div>
                <div class="form-res">
                    <label for="room-category">Catégorie de chambre:</label>
                    <select id="room-category" name="room-category" class="input-field-res" required>
                        <?php foreach ($rooms as $room): ?>
                            <option value="<?= htmlspecialchars($room->id)?>" data-price="<?= htmlspecialchars($room->price)?>" data-image="<?= htmlspecialchars($room->urlImg1)?>" data-description="<?= htmlspecialchars($room->description)?>">
                                <?= htmlspecialchars($room->category)?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="form-res">
                    <label for="person-selection">Sélection de personne:</label>
                    <div class="input-group-res">
                        <input type="text" id="person-selection" name="person-selection" class="input-pass-res" readonly>
                        <button type="button" id="person-selection-button" class="input-button-res">&#x25BC;</button>
                    </div>
                    <div id="person-selection-bubble" class="bubble" style="display: none;">
                        <div class="form-res">
                            <label for="person-category">Catégorie de personne:</label>
                            <select id="person-category" class="input-field">
                                <option value="children">Enfants</option>
                                <option value="students">Étudiants</option>
                                <option value="adults" selected>Adultes</option>
                            </select>
                        </div>
                        <div class="form-res">
                            <label for="person-count">Nombre:</label>
                            <div class="dropdown">
                                <button type="button" class="btn-decrease" data-target="person-count">-</button>
                                <input type="number" id="person-count" class="input-field" value="1" min="0" max="10" readonly>
                                <button type="button" class="btn-increase" data-target="person-count">+</button>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="form-group-res">
                    <button type="submit" class="submit-button">Réserver</button>
                </div>
            </div>

            <div id="room-tooltip" class="tooltip"></div>

            <div id="total-price" class="total-price"></div>
        </form>
    </div>
</main>
<footer class="footer">
    <p class="footer-text">&copy; 2024 Hotel Neptune. Tous droits réservés.</p>
</footer>
<script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
<script src="https://cdn.jsdelivr.net/npm/flatpickr/dist/l10n/fr.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const dateRangeInput = document.getElementById('date-range');
        const roomSelect = document.getElementById('room-category');
        const personSelectionButton = document.getElementById('person-selection-button');
        const personSelectionBubble = document.getElementById('person-selection-bubble');
        const personCategorySelect = document.getElementById('person-category');
        const personCountInput = document.getElementById('person-count');
        const personSelectionInput = document.getElementById('person-selection');
        const totalPriceDiv = document.getElementById('total-price');
        const tooltip = document.getElementById('room-tooltip');
        const selectedDaysDiv = document.getElementById('selected-days');
        const form = document.querySelector('.reservation-form');

        const personCounts = {
            children: 0,
            students: 0,
            adults: 1,
        };

        function calculateTotalPrice() {
            const dates = dateRangeInput._flatpickr.selectedDates;
            const selectedRoom = roomSelect.options[roomSelect.selectedIndex];
            const pricePerNight = parseFloat(selectedRoom.getAttribute('data-price'));
            const numChildren = personCounts.children;
            const numStudents = personCounts.students;
            const numAdults = personCounts.adults;

            if (dates.length === 2 && !isNaN(pricePerNight)) {
                const checkinDate = dates[0];
                const checkoutDate = dates[1];
                const timeDiff = checkoutDate - checkinDate;
                const daysDiff = timeDiff / (1000 * 3600 * 24);
                if (daysDiff > 0) {
                    const totalPrice = daysDiff * (
                        numChildren * pricePerNight * 0.5 +
                        numStudents * pricePerNight * 0.75 +
                        numAdults * pricePerNight
                    );
                    totalPriceDiv.textContent = `Estimation Prix total: ${totalPrice.toFixed(2)}€`;
                    selectedDaysDiv.textContent = `Votre selection : ${daysDiff} nuit`;
                } else {
                    totalPriceDiv.textContent = '';
                    selectedDaysDiv.textContent = '';
                }
            } else {
                totalPriceDiv.textContent = '';
                selectedDaysDiv.textContent = '';
            }
        }

        function adjustInputWidth(input) {
            const tempSpan = document.createElement('span');
            tempSpan.style.visibility = 'hidden';
            tempSpan.style.whiteSpace = 'nowrap';
            tempSpan.style.fontSize = window.getComputedStyle(input).fontSize;
            tempSpan.textContent = input.value;
            document.body.appendChild(tempSpan);
            input.style.width = `${tempSpan.offsetWidth + 20}px`;
            document.body.removeChild(tempSpan);
        }

        function updatePersonSelectionInput() {
            personSelectionInput.value = `Enfants: ${personCounts.children}, Étudiants: ${personCounts.students}, Adultes: ${personCounts.adults}`;
            adjustInputWidth(personSelectionInput);
        }

        function updateSelectValue(target, increment) {
            const inputElement = document.getElementById(target);
            let currentValue = parseInt(inputElement.value);
            const newValue = currentValue + increment;
            if (newValue >= 0 && newValue <= 10) {
                inputElement.value = newValue;
                const category = personCategorySelect.value;
                personCounts[category] = newValue;
                updatePersonSelectionInput();
                calculateTotalPrice();
            }
        }

        document.querySelectorAll('.btn-increase').forEach(button => {
            button.addEventListener('click', function() {
                updateSelectValue(this.getAttribute('data-target'), 1);
            });
        });

        document.querySelectorAll('.btn-decrease').forEach(button => {
            button.addEventListener('click', function() {
                updateSelectValue(this.getAttribute('data-target'), -1);
            });
        });

        personCategorySelect.addEventListener('change', function() {
            const category = this.value;
            personCountInput.value = personCounts[category];
        });

        personSelectionButton.addEventListener('click', function() {
            personSelectionBubble.style.display = personSelectionBubble.style.display === 'none' ? 'block' : 'none';
        });

        document.addEventListener('click', function(event) {
            if (!personSelectionBubble.contains(event.target) && event.target !== personSelectionButton) {
                personSelectionBubble.style.display = 'none';
            }
        });

        form.addEventListener('submit', function() {
            // Clear previous hidden inputs
            document.querySelectorAll('input[name="person-category[]"], input[name="person-count[]"]').forEach(input => input.remove());

            // Update hidden inputs with the current person counts
            const categories = ['children', 'students', 'adults'];
            categories.forEach(category => {
                const input = document.createElement('input');
                input.type = 'hidden';
                input.name = 'person-category[]';
                input.value = category;
                form.appendChild(input);

                const countInput = document.createElement('input');
                countInput.type = 'hidden';
                countInput.name = 'person-count[]';
                countInput.value = personCounts[category];
                form.appendChild(countInput);
            });
        });

        flatpickr(dateRangeInput, {
            mode: 'range',
            dateFormat: 'Y-m-d',
            minDate: 'today',
            locale: 'fr', // Set the locale to French
            showMonths: 2,
            closeOnSelect: false, // Prevent calendar from closing on date select
            onChange: calculateTotalPrice,
            onReady: function(selectedDates, dateStr, instance) {
                const calendarContainer = instance.calendarContainer;
                calendarContainer.insertBefore(selectedDaysDiv, calendarContainer.firstChild);
            }
        });

        roomSelect.addEventListener('change', function() {
            const selectedOption = roomSelect.options[roomSelect.selectedIndex];
            const image = selectedOption.getAttribute('data-image');
            const price = selectedOption.getAttribute('data-price');
            const description = selectedOption.getAttribute('data-description');

            tooltip.innerHTML = `<img src="${image}" alt="Room Image"><p><strong>Prix:</strong> ${price}€</p><p>${description}</p>`;
            tooltip.style.display = 'block';

            // Position the tooltip below the select element
            const roomSelectRect = roomSelect.getBoundingClientRect();
            tooltip.style.left = `${roomSelectRect.left + window.scrollX}px`;
            tooltip.style.width = `${roomSelectRect.width}px`; // Match the width of the select element

            calculateTotalPrice(); // Recalculate the total price when the room category changes
        });

        roomSelect.addEventListener('blur', function() {
            tooltip.style.display = 'none';
        });

        personCountInput.addEventListener('change', function() {
            const category = personCategorySelect.value;
            personCounts[category] = parseInt(this.value);
            updatePersonSelectionInput(); // Update person selection input
            calculateTotalPrice();
        });

        // Initial update of person selection input
        updatePersonSelectionInput();
        roomSelect.addEventListener('change', function() {
            const selectedOption = roomSelect.options[roomSelect.selectedIndex];
            const image = selectedOption.getAttribute('data-image');
            const price = selectedOption.getAttribute('data-price');
            const description = selectedOption.getAttribute('data-description');

            tooltip.innerHTML = `<img src="${image}" alt="Room Image"><p><strong>Prix:</strong> ${price}€</p><p>${description}</p>`;
            tooltip.style.display = 'block';

            // Position the tooltip below the select element
            const roomSelectRect = roomSelect.getBoundingClientRect();
            tooltip.style.left = `${roomSelectRect.left + window.scrollX}px`;
            tooltip.style.width = `${roomSelectRect.width}px`; // Match the width of the select element

            // Add the shifted class to the total price
            totalPriceDiv.classList.add('shifted');

            calculateTotalPrice(); // Recalculate the total price when the room category changes
        });

        roomSelect.addEventListener('blur', function() {
            tooltip.style.display = 'none';
            // Remove the shifted class from the total price
            totalPriceDiv.classList.remove('shifted');
        });
    });
</script>
</body>
</html>