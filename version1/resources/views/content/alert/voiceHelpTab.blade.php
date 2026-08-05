<!-- ================= Voice Command Sidebar ================= -->
<style>
  #voiceSidebar {
    position: fixed;
    top: 0;
    right: -420px;
    width: 200px;
    height: 100%;
    background-color: #fff;
    box-shadow: -2px 0 10px rgba(0, 0, 0, 0.2);
    transition: right 0.3s ease;
    z-index: 9999;
    overflow-y: auto;
    padding: 20px;
    border-left: 3px solid #007bff;
  }

  #voiceSidebar.active {
    right: 0;
  }

  #voiceSidebarHeader {
    display: flex;
    justify-content: space-between;
    align-items: center;
    border-bottom: 1px solid #ddd;
    padding-bottom: 10px;
    margin-bottom: 15px;
  }

  #voiceSidebarHeader h3 {
    margin: 0;
    font-size: 18px;
    font-weight: 600;
  }

  #voiceSidebarHeader button {
    background: none;
    border: none;
    font-size: 24px;
    cursor: pointer;
    color: #444;
    transition: color 0.2s;
  }

  #voiceSidebarHeader button:hover {
    color: #ff0000;
  }

  #voiceSidebar ul {
    list-style: none;
    padding: 0;
    margin: 0;
  }

  #voiceSidebar li {
    padding: 8px 0;
    border-bottom: 1px dashed #eee;
    font-size: 15px;
  }

  #voiceSidebar li span {
    font-weight: 500;
    color: #007bff;
  }
</style>
<div id="voiceSidebar">
  <div id="voiceSidebarHeader">
    <h3>🎤 Voice Commands</h3>
    <button id="closeSidebar">&times;</button>
  </div>
  <ul>
    <li><span>add</span></li>
    <li><span>close</span></li>
    <li><span>check</span></li>
    <li><span>sales bill</span></li>
    <li><span>sales dc</span></li>
    <li><span>whole sales</span></li>
    <li><span>sales proforma</span></li>
    <li><span>purchase return</span></li>
    <li><span>purchase bill</span></li>
    <li><span>purchase order</span></li>
    <li><span>product stock list</span></li>
    <li><span>product master</span></li>
    <li><span>stock list</span></li>
    <li><span>product details</span></li>
    <li><span>report</span></li>
    <li><span>billing settings</span></li>
    <li><span>client</span></li>
    <li><span>pay</span></li>
    <li><span>attendance</span></li>
    <li><span>employee</span></li>
    <li><span>destination</span></li>
    <li><span>production</span></li>
    <li><span>department</span></li>
    <li><span>unit</span></li>
    <li><span>package</span></li>
    <li><span>tax</span></li>
    <li><span>user</span></li>
    <li><span>role</span></li>
    <li><span>category</span></li>
    <li><span>settings</span></li>
    <li><span>my profile</span></li>
    <li><span>dashboard / go back</span></li>
    <li><span>logout</span></li>
  </ul>
</div>

<script>
  document.addEventListener("DOMContentLoaded", function () {
    const sidebar = document.getElementById("voiceSidebar");
    const closeBtn = document.getElementById("closeSidebar");

    // Toggle sidebar with Alt + V
    document.addEventListener("keydown", (e) => {
      // ALT + V or ALT + 1
      if (e.altKey && (e.key.toLowerCase() === "v" || e.key === "1")) {
        e.preventDefault();
        sidebar.classList.toggle("active");
      }
    });

    // Close button click
    closeBtn.addEventListener("click", () => {
      sidebar.classList.remove("active");
    });
  });
</script>
