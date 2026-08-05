<script>
    const icon = document.getElementById("notification-icon");

// Restore position from localStorage
window.onload = function () {
    let savedPos = localStorage.getItem("notificationPosition");
    
        // Default → top right corner
        icon.style.top = "10px";
        icon.style.right = "260px";
        icon.style.left = "auto";
        icon.style.bottom = "auto";
};

</script>  
<audio id="notifSound" src="{{ asset('assets/img/illustrations/notify.mp3') }}" preload="auto"></audio>

@if(Auth::check() && auth()->user()->notify == 1)
<script>
document.addEventListener("DOMContentLoaded", function () {
    // 🔢 Get previous count from localStorage (or 0 if not found)
    let lastCount = parseInt(localStorage.getItem('lastNotificationCount')) || 0;

    window.fetchNotificationCount = function() {
        fetch("{{ route('notification-count') }}")
            .then(response => response.json())
            .then(data => {
                const badge = document.getElementById("notification-count");
                const count = data.count ?? 0;

                // 🧾 Update badge display
                if (count > 0) {
                    badge.innerText = count;
                    badge.style.display = "inline-block";
                } else {
                    badge.style.display = "none";
                }

                // 🔊 Play sound if new notifications arrived
                if (count > lastCount && count > 0) {
                    const sound = document.getElementById("notifSound");
                    if (sound) sound.play().catch(() => {});
                }

                // 🏷️ Update Chrome tab title dynamically
                if (count > 0) {
                    document.title = "(" + count + ") Sahana";
                } 

                // 💾 Store last count
                lastCount = count;
                localStorage.setItem('lastNotificationCount', count);
            })
            .catch(err => console.error("Error fetching notification count:", err));
    }

    // 🚀 Initial fetch
    fetchNotificationCount();

    // ⏱️ Repeat every 60 seconds
    setInterval(fetchNotificationCount, 60000);
});
</script>
@endif


<script>
const bellicon = document.getElementById("notification-icon");
const popupContainer = document.getElementById("popup-container");
let hideTimeout;
const badge = document.getElementById("notification-count");
// Show popup on hover
bellicon.addEventListener("mouseenter", async () => {
    clearTimeout(hideTimeout);

    // Hide badge
    badge.style.display = "none";

    // Fetch notifications
    let notifications = await fetch("{{ route('notifications.popup') }}")
        .then(res => res.json())
        .catch(() => []);

    // Render popup content
    popupContainer.innerHTML = "";
    if (!notifications.length) {
        popupContainer.innerHTML = `<div class="popup bg-gray">No new notifications</div>`;
    } else {
        notifications.slice(0,5).forEach(n => {
            const popup = document.createElement("div");
            popup.className = "popup";
            popup.style.backgroundColor = n.status_color || "#333";
            popup.innerHTML = `
                <div class="popup-header">
                    <span>From: ${n.sender}</span>
                    <span>Status: ${n.status}</span>
                </div>
                <div class="popup-body">${n.title}</div>
                <div class="popup-footer">${n.created_at}</div>
            `;
            popupContainer.appendChild(popup);
        });
    }

    // Position the popup to the left of the bell
    const rect = bellicon.getBoundingClientRect();
    const popupWidth = 300;
    popupContainer.style.position = "fixed";
    popupContainer.style.top = rect.top + "px";
    popupContainer.style.left = (rect.left - popupWidth - 8) + "px";
    popupContainer.style.display = "flex"; // keep flex
    popupContainer.style.flexDirection = "column"; // explicitly force vertical stacking
    popupContainer.style.zIndex = 9999;
});

// Hide popup on mouse leave
function hidePopup() {
    popupContainer.style.display = "none";
    // Restore badge if count > 0
    if (parseInt(badge.innerText) > 0) {
        badge.style.display = "inline-block";
    }
}

bellicon.addEventListener("mouseleave", () => {
    hideTimeout = setTimeout(hidePopup, 200);
});
popupContainer.addEventListener("mouseenter", () => clearTimeout(hideTimeout));
popupContainer.addEventListener("mouseleave", () => {
    hideTimeout = setTimeout(hidePopup, 200);
});

</script>
<script>
const bell = document.getElementById("notification-icon");
const overlay = document.getElementById("notification-overlay");

// Toggle panel
bell.addEventListener("click", () => {
    overlay.classList.toggle("active");

    if (overlay.classList.contains("active")) {
        bell.style.display = "none"; // hide bell
    } else {
        bell.style.display = "block"; // show bell again
    }
});

// Switch tabs
document.querySelectorAll(".tab-btn").forEach(btn => {
    btn.addEventListener("click", () => {
        document.querySelectorAll(".tab-btn").forEach(b => b.classList.remove("active"));
        document.querySelectorAll(".tab-content").forEach(c => c.classList.remove("active"));

        btn.classList.add("active");
        document.getElementById(btn.dataset.tab).classList.add("active");
    });
});

// Close panel when clicking outside
overlay.addEventListener("click", (e) => {
    if (e.target === overlay) {
        overlay.classList.remove("active");
        bell.style.display = "block"; // restore bell
    }
});
</script>