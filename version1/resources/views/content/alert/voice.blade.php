@if(Auth::check())
<script>
document.addEventListener("DOMContentLoaded", function () {
    let voiceEnabled = {{ auth()->user()->voice ?? 0 }};
    if(voiceEnabled == 1){
        localStorage.setItem("micActive", "true");
         // 🔁 Load mic state from localStorage
    let micActive = localStorage.getItem("micActive");
    let micAutoStarted = localStorage.getItem("micAutoStarted");

    if (!micAutoStarted && micActive === "true") {
        localStorage.setItem("micAutoStarted", "true");
        console.log("🎤 Auto-starting mic (first time after login).");
    } else {
        micActive = (micActive === "true");
    }

    // 🎙️ Initialize recognition
    if ('webkitSpeechRecognition' in window) {
        let recognition = new webkitSpeechRecognition();
        recognition.lang = "en-IN";
        recognition.continuous = true;
        recognition.interimResults = false;

        let isRestarting = false;
        let micAllowed = true;

        // 🎧 Voice Result Handler
        recognition.onresult = function(event) {
            let last = event.results.length - 1;
            let command = event.results[last][0].transcript.toLowerCase().trim();
                console.log(command);

            // 📋 Command List (navigation)
            if (command.includes("sales bill")) window.location.href = "/sales-list?id=99";
            else if (command.includes("sales dc")) window.location.href = "/sales-dc?id=103";
            else if (command.includes("whole sales")) window.location.href = "/sales-whole?id=100";
            else if (command.includes("sales proforma")) window.location.href = "/sales-proforma?id=104";
            else if (command.includes("purchase return")) window.location.href = "/purchase-return?id=93";
            else if (command.includes("purchase bill")) window.location.href = "/purchase-list?id=92";
            else if (command.includes("purchase order")) window.location.href = "/purchase-order?id=91";
            else if (command.includes("product stock list")) window.location.href = "/product-stockList?id=84";
            else if (command.includes("product master")) window.location.href = "/product-list?id=83";
            else if (command.includes("stock list")) window.location.href = "/raw-stockList?id=81";
            else if (command.includes("product details")) window.location.href = "/raw-productList?id=80";
            else if (command.includes("report")) window.location.href = "/report-list?id=102";
            else if (command.includes("billing settings")) window.location.href = "/billing_settings?id=101";
            else if (command.includes("client")) window.location.href = "/client-list?id=96";
            else if (command.includes("pay")) window.location.href = "/pay-roll?id=95";
            else if (command.includes("attendance")) window.location.href = "/attendance?id=94";
            else if (command.includes("employee")) window.location.href = "/employee?id=87";
            else if (command.includes("destination")) window.location.href = "/destination-list?id=86";
            else if (command.includes("production")) window.location.href = "/production-list?id=85";
            else if (command.includes("department")) window.location.href = "/department-list?id=78";
            else if (command.includes("unit")) window.location.href = "/unit-list?id=75";
            else if (command.includes("package")) window.location.href = "/package-list?id=74";
            else if (command.includes("tax")) window.location.href = "/tax-list?id=73";
            else if (command.includes("user")) window.location.href = "/manage-employee?id=21";
            else if (command.includes("role")) window.location.href = "/role-list?id=17";
            else if (command.includes("category")) window.location.href = "/category-list?id=77";
            else if (command.includes("settings")) window.location.href = "/app-settings";
            else if (command.includes("my profile")) window.location.href = "/my-profile";
            else if (command.includes("dashboard") || command.includes("go back")) window.location.href = "/dashboard?id=1";
            else if (command.includes("logout")) window.location.href = "/logout";
            
            // 🎤 Modal control
            else if (command.includes("add") || command.includes("ad") && !command.includes("reload")) {
                let modalEl = document.getElementById('tenantRegistrationModal');
                if (modalEl) {
                    var modal = new bootstrap.Modal(modalEl);
                    modal.show();
                    speak("Modal opened.");
                }
            }
            else if (command.includes("close") || command.includes("cancel")) {
                const allModals = document.querySelectorAll('.modal');
                if (allModals.length > 0) {
                    allModals.forEach(modalEl => {
                        let modalInstance = bootstrap.Modal.getInstance(modalEl);
                        if (!modalInstance) modalInstance = new bootstrap.Modal(modalEl);
                        modalInstance.hide();
                    });
                    speak("All modals have been closed.");
                } else {
                    speak("There are no open modals.");
                }
            }
            else if (command.includes("reload") || command.includes("refresh")) {
               location.reload();
            }
          else if (command.includes("check")) {
    speak("Checking for new notifications...");

    fetch("/notifications/popup")
        .then(response => response.json())
        .then(result => {
            // 🧩 Normalize the data (handles both array and object forms)
            recognition.stop();
            let notifications = [];
            if (Array.isArray(result)) {
                notifications = result;
            } else if (typeof result === "object" && result !== null) {
                // Convert object with numeric keys into array
                notifications = Object.values(result);
            }

            if (!notifications || notifications.length === 0) {
                speak("There are no new notifications right now.");
                recognition.start();
                return;
            }

            const maxToRead = Math.min(5, notifications.length);
            let delay = 0;

            for (let i = 0; i < maxToRead; i++) {
                const n = notifications[i];
                const message = `From ${n.sender}. ${n.title}. Status is ${n.status || "unknown"}. Message is ${n.msg || "No additional details."}`;

                setTimeout(() => {
                        speak(message, () => {
                            if (i === maxToRead - 1) {
                                // ✅ Resume mic after the last message
                                recognition.start();
                            }
                        });
                    }, delay);
                    delay += 3000;
            }
        })
        .catch(error => {
            console.error("Failed to fetch notifications:", error);
            speak("Sorry, I could not fetch your notifications.");
        });
}


        };

        recognition.onerror = function(event) {
            console.error("Speech Error:", event.error);
            if (event.error === 'not-allowed' || event.error === 'service-not-allowed') {
                micAllowed = false;
                recognition.stop();
                return;
            }
            if (event.error !== 'aborted' && event.error !== 'network') {
                safeRestart();
            }
        };

        recognition.onend = function() {
            if (!micAllowed || !micActive) {
                console.warn("🎙️ Mic stopped manually or permission denied.");
                return;
            }
            safeRestart();
        };

        function safeRestart() {
            if (isRestarting || !micActive) return;
            isRestarting = true;
            setTimeout(() => {
                try {
                    recognition.start();
                    console.log("🔁 Speech recognition restarted.");
                } catch (e) {
                    console.warn("Restart failed:", e.message);
                }
                isRestarting = false;
            }, 1500);
        }

        // 🔊 Female Voice
        function speak(text) {
        const utterance = new SpeechSynthesisUtterance(text);
        utterance.lang = "en-IN";
        utterance.pitch = 2;
        utterance.rate = 0.8;
        utterance.volume = 1;

        function setFemaleVoice() {
            const voices = speechSynthesis.getVoices();
            if (!voices.length) {
                console.warn("⚠️ Voices not yet loaded — will retry.");
                return false;
            }

            // Try to find a female-sounding voice
            const femaleVoice = voices.find(v =>
                v.name.toLowerCase().includes("female") ||
                v.name.toLowerCase().includes("woman") ||
                v.name.toLowerCase().includes("samantha") ||
                v.name.toLowerCase().includes("zira") ||
                v.name.toLowerCase().includes("uk english female") ||
                (v.lang.startsWith("en") && v.name.toLowerCase().includes("google"))
            );

            if (femaleVoice) {
                utterance.voice = femaleVoice;
                console.log("🎙️ Using female voice:", femaleVoice.name);
            } else {
                console.warn("⚠️ No female voice found — using default system voice.");
            }

            speechSynthesis.speak(utterance);
            return true;
        }

        // If voices are already loaded
        if (speechSynthesis.getVoices().length) {
            setFemaleVoice();
        } else {
            // Wait for them to load (common in Chrome)
            speechSynthesis.onvoiceschanged = () => {
                if (!setFemaleVoice()) {
                    // Retry after a short delay
                    setTimeout(setFemaleVoice, 500);
                }
            };
        }
    }


        // 🚀 Start mic only if active
        if (micActive) {
            recognition.start();
            // speak("Voice recognition activated.");
        } else {
            console.log("⏸️ Mic is off — not starting recognition.");
        }
    } else {
        console.warn("⚠️ Speech recognition not supported in this browser.");
    }
    }
   
});
</script>
@endif
