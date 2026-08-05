@auth
@php
    $users = App\Models\User::where('status', '!=', 2)
        ->whereNotIn('id', [1,auth()->user()->id])
        ->where('type', 1)
        ->get(['id','name','profile_image'])
        ->toArray();

$statusList = App\Models\Status::where('category', 6)->get();
@endphp
@endauth
<style>
/* Overlay background */
#notification-overlay {
    position: fixed;
    bottom: 0;
    right: 0;
    width: 0;
    height: 0;
    /* background: rgba(0,0,0,0.5); */
    z-index: 10000;
    overflow: hidden;
    transition: all 0.5s ease;
}

/* Notification panel */
#notification-panel {
    position: absolute;
    bottom: 0;
    right: 0;
    width: 60vw;
    height: 88vh;
    background: #fff;
    border-top-left-radius: 16px;
    box-shadow: -6px -6px 20px rgba(0,0,0,0.2);
    transform: scale(0);
    transform-origin: bottom right;
    transition: transform 0.5s ease;
    display: flex;
    flex-direction: column;
    font-family: "Segoe UI", Arial, sans-serif;
}

/* Show state */
#notification-overlay.active {
    width: 100vw;
    height: 100vh;
}
#notification-overlay.active #notification-panel {
    transform: scale(1);
}

/* Top header */
.panel-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 14px 20px;
    border-bottom: 1px solid #eee;
    background: #f9fafb;
}
.panel-header h2 {
    font-size: 16px;
    font-weight: 600;
    display: flex;
    align-items: center;
    gap: 8px;
    margin: 0;
    color: #333;
}
.panel-header .mdi {
    font-size: 20px;
    color: #1967d2;
}
.panel-header .close-btn {
    border: none;
    background: none;
    cursor: pointer;
    font-size: 20px;
    color: #666;
    transition: color 0.2s ease;
}
.panel-header .close-btn:hover {
    color: #000;
}


/* Content container (sidebar + main) */
.panel-body {
    flex: 1;
    display: flex;
    overflow: hidden;
}

/* Sidebar tabs */
.tab-sidebar {
    width: 220px;
    background: #fafafa;
    border-right: 1px solid #eee;
    display: flex;
    flex-direction: column;
    padding-top: 10px;
}
.tab-sidebar button {
    padding: 12px 18px;
    border: none;
    background: none;
    text-align: left;
    font-size: 14px;
    cursor: pointer;
    display: flex;
    align-items: center;
    gap: 12px;
    color: #555;
    transition: background 0.2s ease, color 0.2s ease;
}
.tab-sidebar button .mdi {
    font-size: 18px;
}
.tab-sidebar button:hover {
    background: #f1f3f4;
    color: #000;
}
.tab-sidebar button.active {
    background: #e8f0fe;
    color: #1967d2;
    font-weight: 600;
}

/* Main section */
.tab-main {
    flex: 1;
    display: flex;
    flex-direction: column;
}

/* Header actions */
.tab-header-actions {
    display: flex;
    justify-content: space-between; /* left + right sides */
    align-items: center;
    padding: 10px 16px;
    border-bottom: 1px solid #eee;
    background: #fff;
}

.tab-header-actions .left-actions,
.tab-header-actions .right-actions {
    display: flex;
    align-items: center;
    gap: 14px;
}

.tab-header-actions button {
    border: none;
    background: none;
    cursor: pointer;
    font-size: 13px;
    color: #555;
    display: flex;
    align-items: center;
    gap: 6px;
    transition: color 0.2s ease;
}
.tab-header-actions button .mdi {
    font-size: 18px;
}
.tab-header-actions button:hover {
    color: #000;
}

/* Tab content */
.tab-content {
    flex: 1;
    padding: 20px;
    display: none;
    overflow-y: auto;
}
.tab-content.active {
    display: block;
    animation: fadeIn 0.3s ease;
}

/* Custom scrollbar */
.tab-content::-webkit-scrollbar {
    width: 8px;
}
.tab-content::-webkit-scrollbar-thumb {
    background: #ccc;
    border-radius: 4px;
}
.tab-content::-webkit-scrollbar-thumb:hover {
    background: #999;
}
@keyframes fadeIn {
    from { opacity: 0; }
    to { opacity: 1; }
}

/* Floating compose button */
.compose-fab {
    position: absolute;
    bottom: 20px;
    right: 20px;
    background: #1967d2;
    color: #fff;
    border: none;
    border-radius: 50%;
    width: 56px;
    height: 56px;
    font-size: 26px;
    cursor: pointer;
    display: flex;
    align-items: center;
    justify-content: center;
    box-shadow: 0 4px 12px rgba(0,0,0,0.25);
    transition: background 0.3s ease;
}
.compose-fab:hover {
    background: #1558b0;
}

/* Compose modal */
/* ===== Compose Modal ===== */
#compose-modal {
    display: none;
    position: fixed;
    top: 50%;
    left: 70%;
    transform: translate(-50%, -50%);
    width: 520px;
    background: #fff;
    border-radius: 12px;
    box-shadow: 0 8px 30px rgba(0,0,0,0.25);
    z-index: 10001;
    padding: 20px;
    font-family: "Segoe UI", Arial, sans-serif;
}
#compose-modal.active { display: block; }

#compose-modal h3 {
    margin: 0 0 15px;
    font-size: 18px;
    font-weight: 600;
    color: #1967d2;
    display: flex;
    align-items: center;
    gap: 8px;
}

#compose-modal label {
    font-size: 13px;
    font-weight: 600;
    color: #555;
    margin-top: 12px;
    display: block;
}

#compose-modal input,
#compose-modal textarea {
    width: 100%;
    padding: 10px;
    font-size: 14px;
    border: 1px solid #ddd;
    border-radius: 6px;
    margin-top: 5px;
}

#compose-modal textarea {
    resize: vertical;
    min-height: 120px;
}

#compose-modal .actions {
    margin-top: 15px;
    display: flex;
    justify-content: flex-end;
    gap: 10px;
}
#compose-modal button {
    border: none;
    padding: 8px 16px;
    border-radius: 6px;
    font-size: 14px;
    cursor: pointer;
}
#compose-modal .send-btn {
    background: #1967d2;
    color: #fff;
}
#compose-modal .cancel-btn {
    background: #f1f3f4;
}
#compose-modal select {
    width: 100%;
    padding: 10px;
    font-size: 14px;
    border: 1px solid #ddd;
    border-radius: 6px;
    margin-top: 5px;
    background: #fff;
    appearance: none; /* removes default arrow style in most browsers */
    -webkit-appearance: none;
    -moz-appearance: none;
    cursor: pointer;
}

/* Optional: add a custom arrow to match style */
#compose-modal select {
    background-image: url("data:image/svg+xml;charset=US-ASCII,%3Csvg width='10' height='5' viewBox='0 0 10 5' xmlns='http://www.w3.org/2000/svg'%3E%3Cpath d='M0 0l5 5 5-5H0z' fill='%23333'/%3E%3C/svg%3E");
    background-repeat: no-repeat;
    background-position: right 10px center;
    background-size: 10px 5px;
}

/* ===== Recipients Box ===== */
.recipient-box {
    border: 1px solid #ddd;
    border-radius: 6px;
    padding: 6px;
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    gap: 6px;
    cursor: text;
    position: relative;
    min-height: 45px;
}

.selected-users {
    display: flex;
    flex-wrap: wrap;
    gap: 6px;
}

.selected-users .chip {
    background: #e8f0fe;
    color: #1967d2;
    padding: 4px 10px 4px 6px;
    border-radius: 20px;
    display: flex;
    align-items: center;
    gap: 6px;
    font-size: 13px;
}
.selected-users .chip img {
    width: 22px;
    height: 22px;
    border-radius: 50%;
    object-fit: cover;
}
.selected-users .chip i {
    cursor: pointer;
    font-size: 16px;
}

#user_search {
    border: none;
    outline: none;
    flex: 1;
    min-width: 140px;
    padding: 6px;
    font-size: 14px;
}

/* ===== Suggestions Dropdown ===== */
.user-suggestions {
    position: absolute;
    top: 100%;
    left: 0;
    background: #fff;
    border: 1px solid #ddd;
    width: 100%;
    max-height: 220px;
    overflow-y: auto;
    z-index: 1000;
    display: none;
}
.user-suggestions div {
    padding: 8px 12px;
    cursor: pointer;
    display: flex;
    align-items: center;
    gap: 10px;
}
.user-suggestions div img {
    width: 28px;
    height: 28px;
    border-radius: 50%;
    object-fit: cover;
}
.user-suggestions div:hover {
    background: #f1f3f4;
}  

.system-msg {
    border-bottom: 1px solid #eee;
    padding: 12px 0;
}
.msg-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
}
.msg-profile {
    width: 36px;
    height: 36px;
    border-radius: 50%;
    object-fit: cover;
    margin-right: 10px;
}
.msg-info {
    flex: 1;
    display: flex;
    flex-direction: column;
    font-size: 13px;
}
.msg-info .time {
    font-size: 12px;
    color: #888;
}
.msg-title {
    font-weight: 600;
    margin: 6px 0;
    cursor: pointer;
}
.msg-body {
    font-size: 14px;
    color: #444;
    margin-left: 46px;
}
.delete-btn {
    border: none;
    background: none;
    cursor: pointer;
    color: #888;
}
.delete-btn:hover {
    color: red;
}

.system-card {
    background: #fff;
    border-top: 1px solid #888;
    border-bottom: 1px solid #888;
    border-right: 1px solid #888;
    border-left: 1px solid #888;
    padding: 10px;
    transition: background 0.2s ease;
    margin-bottom: 8px;  /* space between cards */
    border-radius: 6px;   /* optional: smooth corners */
}


.system-card:hover {
    background: #f9f9f9;
    cursor: pointer;
}

/* Unread notification highlight */
.system-card.unread {
    background: #eaf2ff; /* light blue highlight */
    border-left: 4px solid #1967d2; /* Gmail style blue stripe */
}

.system-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    margin-bottom: 6px;
}

.system-left {
    display: flex;
    align-items: center;
    gap: 10px;
}

.system-avatar {
    width: 40px;
    height: 40px;
    border-radius: 50%;
    object-fit: cover;
    flex-shrink: 0;
    box-shadow: 0 2px 6px rgba(0,0,0,0.1);
}

.system-left strong {
    font-size: 14px;
    color: #333;
}

.delete-btn {
    background: none;
    border: none;
    cursor: pointer;
    color: #888;
    font-size: 18px;
    transition: color 0.2s;
}
.delete-btn:hover {
    color: #e53935;
}

.system-row {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-top: 6px;
    padding: 10px 12px;
    border-radius: 6px;
    cursor: pointer; /* 👈 hand cursor */
    transition: background 0.2s ease;
}

.system-row:hover {
    background: #f5f5f5; /* 👈 light hover effect like Gmail */
}
.system-title{
    font-size: 14px;
    font-weight: 600;
    color: #1967d2;
    text-decoration: none;
}
/* .system-title:hover {
    text-decoration: underline;
} */

.system-status {
    font-size: 13px;
    font-weight: 600;
    text-align: center;
}

.system-time {
    font-size: 12px;
    color: #888;
    text-align: right;
}

.system-body {
    margin: 6px 0 0 50px;
    font-size: 13px;
    color: #444;
    line-height: 1.5;
}

.detail-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 8px 12px;
    border-bottom: 1px solid #ddd;
}

.detail-header button {
    background: none;
    border: none;
    cursor: pointer;
    font-size: 16px;
    color: #444;
}

.detail-body {
    padding: 16px;
    font-family: Arial, sans-serif;
    color: #222;
}

.detail-sender {
    display: flex;
    align-items: center;
    gap: 12px;
    margin-bottom: 20px;
}

.detail-sender strong {
    font-size: 15px;
    color: #111;
}

/* Subject + Status row */
.detail-subject-status {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 16px;
}

.detail-subject-status .label {
    font-weight: bold;
    font-size: 14px;
    color: #444;
}

.subject {
    font-weight: bold;
    font-size: 15px;
    color: #1967d2; /* blue like Gmail */
}

.status {
    font-weight: 600;
    font-size: 14px;
}

/* Message section */
.detail-message {
    margin-top: 10px;
}

.detail-message .label {
    display: block;
    font-weight: bold;
    font-size: 14px;
    margin-bottom: 6px;
    color: #444;
}

.message {
    font-size: 15px;
    font-weight: 500;
    color: #111;
    margin: 0;
    line-height: 1.5;
}

#notif-message.success {
    background: #e6f4ea;
    color: #137333;
    border-left: 4px solid #34a853;
}
#notif-message.error {
    background: #fce8e6;
    color: #d93025;
    border-left: 4px solid #ea4335;
}

</style>
<style>
.confirm-overlay {
  position: fixed;
  top: 0; left: 0;
  width: 100%; height: 100%;
  background: rgba(0,0,0,0.4);
  display: flex;
  align-items: center;      /* vertically center */
  justify-content: flex-start; /* move to the left */
  padding-left: 850px;       /* optional: some space from the left edge */
  z-index: 10002;
}

.confirm-box {
  background: #fff;
  padding: 20px 25px;
  border-radius: 10px;
  max-width: 350px;
  text-align: center;
  box-shadow: 0 5px 15px rgba(0,0,0,0.3);
}

.confirm-actions {
  margin-top: 15px;
  display: flex;
  justify-content: space-around;
}
.pagination-info {
  display: inline-block;
  margin: 0 10px;
  font-size: 14px;
  font-weight: 500;
}

</style>

@auth
<div id="notification-overlay">
    <div id="notification-panel">
    <!-- Top header -->
    <div class="panel-header">
        <h2><i class="mdi mdi-bell-ring"></i> Notifications</h2>
        <button class="close-btn" id="close-panel"><i class="mdi mdi-close"></i></button>
    </div>

    <!-- Body -->
    <div class="panel-body">
        <!-- Sidebar Tabs -->
        <div class="tab-sidebar">
            <button class="tab-btn active" data-tab="system"><i class="mdi mdi-bullhorn"></i> System</button>
            <button class="tab-btn" data-tab="inbox"><i class="mdi mdi-inbox"></i> Inbox</button>
            <button class="tab-btn" data-tab="sent"><i class="mdi mdi-send"></i> Sent</button>
        </div>

        <!-- Main Content -->
        <div class="tab-main">
            <!-- Top Actions -->
            <div class="tab-header-actions">
                <!-- Left side -->
                <div class="left-actions">
                    <button class="prev-btn" title="Previous"><i class="mdi mdi-chevron-left"></i></button>
                    <button class="next-btn" title="Next"><i class="mdi mdi-chevron-right"></i></button>
                    <button class="refresh-btn" title="Refresh"><i class="mdi mdi-refresh"></i></button>
                </div>

                <div class="pagination-info" id="pagination-info">0-0</div>

                <!-- Right side -->
                <div class="right-actions">
                    <button class="mark-read-btn"><i class="mdi mdi-check-all"></i> Mark all as read</button>
                    <button class="clear-btn"><i class="mdi mdi-trash-can-outline"></i> Clear all</button>
                </div>
            </div>

            <div id="notif-message" style="display:none; padding:8px 16px; font-size:13px; font-weight:500;"></div>

            <!-- ================= SYSTEM ================= -->
            <div id="system" class="tab-content active">
                <div id="system-list"></div>
                <div id="system-detail" style="display:none;">
                    <div class="detail-header">
                        <button id="back-btn-system"><i class="mdi mdi-arrow-left"></i> Back</button>
                        <button id="delete-btn-system"><i class="mdi mdi-trash-can-outline"></i></button>
                    </div>
                    <div class="detail-body">
                        <div class="detail-sender">
                            <img id="detail-avatar-system" class="system-avatar" src="" alt="">
                            <div>
                                <strong id="detail-sender-system"></strong><br>
                                <span id="detail-time-system" class="system-time"></span>
                            </div>
                        </div>
                        <div class="detail-subject-status">
                            <div><span class="label">Subject:</span> <span id="detail-title-system" class="subject"></span></div>
                            <div><span class="label">Status:</span> <span id="detail-status-system" class="status"></span></div>
                        </div>
                        <div class="detail-message">
                            <span class="label">Message:</span>
                            <p id="detail-msg-system" class="message"></p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- ================= INBOX ================= -->
            <div id="inbox" class="tab-content">
                <div id="inbox-list"></div>
                <div id="inbox-detail" style="display:none;">
                    <div class="detail-header">
                        <button id="back-btn-inbox"><i class="mdi mdi-arrow-left"></i> Back</button>
                        <button id="delete-btn-inbox"><i class="mdi mdi-trash-can-outline"></i></button>
                    </div>
                    <div class="detail-body">
                        <div class="detail-sender">
                            <img id="detail-avatar-inbox" class="system-avatar" src="" alt="">
                            <div>
                                <strong id="detail-sender-inbox"></strong><br>
                                <span id="detail-time-inbox" class="system-time"></span>
                            </div>
                        </div>
                        <div class="detail-subject-status">
                            <div><span class="label">Subject:</span> <span id="detail-title-inbox" class="subject"></span></div>
                            <div><span class="label">Status:</span> <span id="detail-status-inbox" class="status"></span></div>
                        </div>
                        <div class="detail-message">
                            <span class="label">Message:</span>
                            <p id="detail-msg-inbox" class="message"></p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- ================= SENT ================= -->
            <div id="sent" class="tab-content">
                <div id="sent-list"></div>
                <div id="sent-detail" style="display:none;">
                    <div class="detail-header">
                        <button id="back-btn-sent"><i class="mdi mdi-arrow-left"></i> Back</button>
                        <button id="delete-btn-sent"><i class="mdi mdi-trash-can-outline"></i></button>
                    </div>
                    <div class="detail-body">
                        <div class="detail-sender">
                            <img id="detail-avatar-sent" class="system-avatar" src="" alt="">
                            <div>
                                <strong id="detail-sender-sent"></strong><br>
                                <span id="detail-time-sent" class="system-time"></span>
                            </div>
                        </div>
                        <div class="detail-subject-status">
                            <div><span class="label">Subject:</span> <span id="detail-title-sent" class="subject"></span></div>
                            <div><span class="label">Status:</span> <span id="detail-status-sent" class="status"></span></div>
                        </div>
                        <div class="detail-message">
                            <span class="label">Message:</span>
                            <p id="detail-msg-sent" class="message"></p>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>

    <!-- Floating Compose -->
    <button class="compose-fab"><i class="mdi mdi-pencil"></i></button>
</div>


<!-- Compose Modal -->
<div id="compose-modal">
    <h3><i class="mdi mdi-pencil"></i> New Message</h3>
    <form id="compose-form">
        @csrf
        <label>Subject</label>
        <input type="text" name="subject" required>

        <label>Recipients</label>
        <div class="recipient-box">
            <div class="selected-users" id="selected-users"></div>
            <input type="text" id="user_search" placeholder="Type a name..." autocomplete="off">
            <div class="user-suggestions" id="user-suggestions"></div>
        </div>
        <input type="hidden" name="user_ids" id="user_ids">

        <label>Status</label>
        <select name="status" required>
            <option value="" disabled selected>-- Select Status --</option>
            @foreach($statusList as $status)
                <option value="{{ $status->id }}">{{ $status->name }}</option>
            @endforeach
        </select>

        <label>Message</label>
        <textarea name="message" required></textarea>

        <div class="actions">
            <button type="button" class="cancel-btn">Cancel</button>
            <button type="submit" class="send-btn">Send</button>
        </div>
    </form>
</div>

<div id="confirm-modal" class="confirm-overlay" style="display:none;">
  <div class="confirm-box">
    <p id="confirm-text">Are you sure?</p>
    <div class="confirm-actions">
      <button id="confirm-yes" class="btn me-2" style="background:#1967d2; color:#fff; border:none;">Yes</button>
      <button id="confirm-no" class="btn"  style="background:#f1f3f4; color:#000; border:none;">No</button>
    </div>
  </div>
</div>


<script>
    // ===== Compose Modal Toggle =====
const composeFab = document.querySelector(".compose-fab");
const composeModal = document.getElementById("compose-modal");
const cancelBtn = document.querySelector("#compose-modal .cancel-btn");

// Open modal when FAB is clicked
composeFab.addEventListener("click", () => {
    composeModal.classList.add("active");
});

// Close modal on cancel
cancelBtn.addEventListener("click", () => {
    composeModal.classList.remove("active");
});

// Optional: Close when clicking outside modal
window.addEventListener("click", (e) => {
    if (e.target === composeModal) {
        composeModal.classList.remove("active");
    }
});

</script>
<script>
document.getElementById("close-panel").addEventListener("click", () => {
    document.getElementById("notification-overlay").classList.remove("active");
    document.getElementById("notification-icon").style.display = "block"; // restore bell
});
</script>

<script>
document.addEventListener("DOMContentLoaded", function() {
    const users = @json($users);
    const userSearch = document.getElementById("user_search");
    const suggestions = document.getElementById("user-suggestions");
    const selectedUsers = document.getElementById("selected-users");
    const hiddenInput = document.getElementById("user_ids");

    let selected = [];

    function renderChips() {
        selectedUsers.innerHTML = "";
        selected.forEach(user => {
            let chip = document.createElement("div");
            chip.className = "chip";
            chip.innerHTML = `<img src="{{ asset('profile_images') }}/${user.profile_image}" alt="">
                              <span>${user.name}</span>
                              <i class="mdi mdi-close-circle"></i>`;
            chip.querySelector("i").onclick = () => {
                selected = selected.filter(u => u.id !== user.id);
                updateHiddenInput();
                renderChips();
            };
            selectedUsers.appendChild(chip);
        });
    }

    function updateHiddenInput() {
        hiddenInput.value = selected.map(u => u.id).join(",");
    }

    userSearch.addEventListener("input", function() {
        let query = this.value.toLowerCase();
        suggestions.innerHTML = "";
        if (query.length > 0) {
            let matches = users.filter(u => u.name.toLowerCase().includes(query) && !selected.find(s => s.id === u.id));
            if (matches.length > 0) {
                suggestions.style.display = "block";
                matches.forEach(u => {
                    let option = document.createElement("div");
                    option.innerHTML = `<img src="{{ asset('profile_images') }}/${u.profile_image}" alt=""> <span>${u.name}</span>`;
                    option.onclick = () => {
                        selected.push(u);
                        renderChips();
                        updateHiddenInput();
                        userSearch.value = "";
                        suggestions.style.display = "none";
                    };
                    suggestions.appendChild(option);
                });
            } else {
                suggestions.style.display = "none";
            }
        } else {
            suggestions.style.display = "none";
        }
    });

    document.querySelector("#compose-modal .cancel-btn").addEventListener("click", () => {
        document.getElementById("compose-modal").classList.remove("active");
    });
});

</script>

<script>
 const pageSize = 50; // items per page
let currentPage = { system: 1, inbox: 1, sent: 1 };
let totalItems = { system: 0, inbox: 0, sent: 0 };
let currentTab = "system";

// ========== Load Functions ==========
function loadSystemMessages() {
    fetchMessages("system", currentPage.system);
}

function loadInboxMessages() {
    fetchMessages("inbox", currentPage.inbox);
}

function loadSentMessages() {
    fetchMessages("sent", currentPage.sent);
}

// ========== Fetch with pagination ==========
function fetchMessages(tab, page) {
    fetch(`/` + tab + `-messages?page=` + page + `&per_page=` + pageSize)
        .then(res => res.json())
        .then(data => {
            totalItems[tab] = data.total;
            renderMessages(data.messages, tab);
            updatePaginationLabel(tab);
        });
}

// ========== Pagination label ==========
function updatePaginationLabel(tab) {
    const start = (currentPage[tab] - 1) * pageSize + 1;
    const end = Math.min(currentPage[tab] * pageSize, totalItems[tab]);

    let label = document.getElementById("pagination-info");
    if (!label) {
        // select the left-actions inside the current tab
        const tabContent = document.getElementById(tab);
        const leftActions = tabContent.querySelector(".left-actions");
        if (!leftActions) return; // safety check

        label = document.createElement("span");
        label.id = "pagination-info";
        label.style.margin = "0 10px";
        leftActions.appendChild(label);
    }
    label.textContent = `${start}-${end} of ${totalItems[tab]}`;
}

// ================= RENDER HELPER =================
function renderMessages(messages, tab) {
    const container = document.getElementById(`${tab}-list`);
    container.innerHTML = "";

    if (!messages || messages.length === 0) {
        container.innerHTML = "<p>No messages</p>";
        return;
    }

    messages.forEach(msg => {
        const card = document.createElement("div");
        card.className = "system-card";
        if (msg.read === 0) card.classList.add("unread");

        card.innerHTML = `
            <div class="system-header">
                <div class="system-left">
                    <img src="{{ asset('profile_images') }}/${msg.profile}" class="system-avatar">
                    <strong>${msg.sender}</strong>
                </div>
                <button class="delete-btn" data-id="${msg.id}" data-delTab="${tab}">
                    <i class="mdi mdi-trash-can-outline"></i>
                </button>
            </div>
            <div class="system-row" data-id="${msg.id}">
                <div class="system-title"><strong>${msg.title}</strong></div>
                <div class="system-status" style="color:${msg.status_color}">${msg.status ?? ''}</div>
                <div class="system-time">${msg.created_at}</div>
            </div>
        `;

        // ✅ Row click (mark as read)
        card.querySelector(".system-row").addEventListener("click", () => {
             fetch("{{ route('notify.read') }}", {
                method: "POST",
                headers: {
                    "Content-Type": "application/json",
                    "X-CSRF-TOKEN": "{{ csrf_token() }}"
                },
                body: JSON.stringify({ id: msg.id, tab: tab })
            });
            openDetail(msg, tab);
           
        });

        // ✅ Delete
        card.querySelector(".delete-btn").addEventListener("click", e => {
            e.stopPropagation();
            const id = e.currentTarget.getAttribute("data-id");
            const delTab = e.currentTarget.getAttribute("data-deltab");

            showConfirmDialog("Delete this message?", () => {
                card.remove();
                fetch("{{ route('notify-system-delete') }}", {
                    method: "POST",
                    headers: {
                        "Content-Type": "application/json",
                        "X-CSRF-TOKEN": "{{ csrf_token() }}"
                    },
                    body: JSON.stringify({ id: id, tab: delTab })
                })
                .then(res => res.json())
                .then(response => {
                    if (response.success) {
                        showNotifMessage("Message deleted!", "success");
                        fetchNotificationCount();
                        reloadTab(tab);
                    } else {
                        showNotifMessage("Failed to delete", "error");
                    }
                });
            });
        });

        container.appendChild(card);
    });
}

// ================= HELPERS =================
function reloadTab(tab) {
    if (tab === "system") loadSystemMessages();
    if (tab === "inbox") loadInboxMessages();
    if (tab === "sent") loadSentMessages();
}

// ================= MARK ALL READ =================
function markAllRead(tab) {
    showConfirmDialog("Mark all messages as read?", () => {
        fetch("{{ route('mark-all-read') }}", {
            method: "POST",
            headers: {
                "Content-Type": "application/json",
                "X-CSRF-TOKEN": "{{ csrf_token() }}"
            },
            body: JSON.stringify({ tab: tab })
        })
        .then(res => res.json())
        .then(response => {
            if (response.success) {
                showNotifMessage("All marked as read!", "success");
                fetchNotificationCount();
                reloadTab(tab);
            } else {
                showNotifMessage("Failed to mark all read", "error");
            }
        });
    });
}

// ================= CLEAR ALL =================
function clearAll(tab) {
    showConfirmDialog("Clear all messages?", () => {
        fetch("{{ route('clear-all') }}", {
            method: "POST",
            headers: {
                "Content-Type": "application/json",
                "X-CSRF-TOKEN": "{{ csrf_token() }}"
            },
            body: JSON.stringify({ tab: tab })
        })
        .then(res => res.json())
        .then(response => {
            if (response.success) {
                showNotifMessage("All messages cleared!", "success");
                reloadTab(tab);
            } else {
                showNotifMessage("Failed to clear all", "error");
            }
        });
    });
}

function showNotifMessage(text, type = 'success') { 
    const box = document.getElementById('notif-message'); 
    box.className = type; 
    // success or error 
    box.innerText = text; 
    box.style.display = 'block'; 
    setTimeout(() => { 
    box.style.display = 'none'; 
    }, 3000); 
}

function showConfirmDialog(message, onYes) {
    const modal = document.getElementById("confirm-modal");
    const text = document.getElementById("confirm-text");
    const yesBtn = document.getElementById("confirm-yes");
    const noBtn = document.getElementById("confirm-no");

    text.innerText = message;
    modal.style.display = "flex";

    // Cleanup old listeners
    yesBtn.onclick = null;
    noBtn.onclick = null;

    yesBtn.onclick = () => {
        modal.style.display = "none";
        if (typeof onYes === "function") onYes();
    };

    noBtn.onclick = () => {
        modal.style.display = "none";
    };
}

function openDetail(msg, tab) {
    // Hide list, show detail for the active tab
    fetchNotificationCount();
    document.getElementById(`${tab}-list`).style.display = "none";
    document.getElementById(`${tab}-detail`).style.display = "block";

    // Fill details
    document.getElementById(`detail-avatar-${tab}`).src = "{{ asset('profile_images') }}/" + msg.profile;
    document.getElementById(`detail-sender-${tab}`).innerText = msg.sender;
    document.getElementById(`detail-time-${tab}`).innerText = msg.created_at;
    document.getElementById(`detail-title-${tab}`).innerText = msg.title;
    document.getElementById(`detail-status-${tab}`).innerText = msg.status;
    document.getElementById(`detail-status-${tab}`).style.color = msg.status_color;
    document.getElementById(`detail-msg-${tab}`).innerText = msg.msg;

    // Back button
    document.getElementById(`back-btn-${tab}`).onclick = () => {
        reloadTab(tab);
        document.getElementById(`${tab}-detail`).style.display = "none";
        document.getElementById(`${tab}-list`).style.display = "block";
    };

    // Delete button
    document.getElementById(`delete-btn-${tab}`).onclick = () => {
        showConfirmDialog("Delete this message?", () => {
            fetch("{{ route('notify-system-delete') }}", {
                method: "POST",
                headers: {
                    "Content-Type": "application/json",
                    "X-CSRF-TOKEN": "{{ csrf_token() }}"
                },
                body: JSON.stringify({ id: msg.id, tab: tab })
            })
            .then(res => res.json())
            .then(response => {
                if (response.success) {
                    showNotifMessage("Message deleted!", "success");
                    reloadTab(tab);
                    document.getElementById(`${tab}-detail`).style.display = "none";
                    document.getElementById(`${tab}-list`).style.display = "block";
                } else {
                    showNotifMessage("Failed to delete", "error");
                }
            });
        });
    };
}


// ================= TAB SWITCH =================

document.querySelector('[data-tab="system"]').addEventListener("click", () => {
    currentTab = "system";
    currentPage.system = 1;
    loadSystemMessages();
});
document.querySelector('[data-tab="inbox"]').addEventListener("click", () => {
    currentTab = "inbox";
    currentPage.inbox = 1;
    loadInboxMessages();
});
document.querySelector('[data-tab="sent"]').addEventListener("click", () => {
    currentTab = "sent";
    currentPage.sent = 1;
    loadSentMessages();
});

// ========== Refresh Button ==========
document.querySelector(".refresh-btn").addEventListener("click", () => {
    reloadTab(currentTab);
});
document.querySelector(".mark-read-btn").addEventListener("click", () => {
    markAllRead(currentTab);
});
document.querySelector(".clear-btn").addEventListener("click", () => {
    clearAll(currentTab);
});

document.querySelector(".next-btn").addEventListener("click", () => {
    if (currentPage[currentTab] * pageSize < totalItems[currentTab]) {
        currentPage[currentTab]++;
        reloadTab(currentTab);
    }
});
document.querySelector(".prev-btn").addEventListener("click", () => {
    if (currentPage[currentTab] > 1) {
        currentPage[currentTab]--;
        reloadTab(currentTab);
    }
});

document.getElementById("compose-form").addEventListener("submit", function(e) {
    e.preventDefault(); // prevent normal form submit

    document.getElementById("compose-modal").classList.remove("active");
    // Show confirmation before sending
    showConfirmDialog("Send this message?", () => {
        const form = e.target;
        const formData = new FormData(form);

        // Convert FormData to JSON
        const data = {};
        formData.forEach((value, key) => data[key] = value);

        fetch("{{ route('send-group') }}", {
            method: "POST",
            headers: {
                "Content-Type": "application/json",
                "X-CSRF-TOKEN": "{{ csrf_token() }}"
            },
            body: JSON.stringify(data)
        })
        .then(res => res.json())
        .then(res => {
            if (res.success) {
                showNotifMessage("Message sent!", "success");

                // Switch to Sent tab
                currentTab = "sent";
                document.querySelector('[data-tab="sent"]').click(); // triggers tab click
                reloadTab("sent"); // reload Sent messages
            } else {
                showNotifMessage("Failed to send message", "error");
            }
        })
        .catch(err => {
            console.error(err);
            showNotifMessage("An error occurred", "error");
        });
    });
});

// ================= INIT =================
loadSystemMessages();
</script>

@endauth
