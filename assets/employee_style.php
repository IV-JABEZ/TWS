<?php
// employee_style.php
?>
<style>
@import url('https://fonts.googleapis.com/css2?family=Orbitron:wght@400;600;700&family=Inter:wght@300;400;600&display=swap');

/* =========================
   BASE
========================= */
body {
    margin: 0;
    background: #0a0f2c;
    color: white;
    font-family: 'Inter', sans-serif;
}

/* GRID BACKGROUND */
body::before {
    content: "";
    position: fixed;
    width: 200%;
    height: 200%;
    background:
        linear-gradient(rgba(255,255,255,0.05) 1px, transparent 1px),
        linear-gradient(90deg, rgba(255,255,255,0.05) 1px, transparent 1px);
    background-size: 50px 50px;
    animation: move 20s linear infinite;
    z-index: -1;
}

@keyframes move {
    0%   { transform: translate(0, 0); }
    100% { transform: translate(-50px, -50px); }
}

/* =========================
   SIDEBAR
========================= */
.sidebar {
    width: 220px;
    height: 100vh;
    position: fixed;
    left: 0;
    top: 0;
    background: rgba(255,255,255,0.08);
    backdrop-filter: blur(12px);
    padding: 25px;
    box-shadow: 0 0 25px rgba(0,255,255,0.3);
    box-sizing: border-box; /* ensures padding doesn't add to the 220px */
}

.sidebar h2 {
    font-family: 'Orbitron';
    color: #00e5ff;
    text-align: center;
    margin-bottom: 25px;
}

/* DEFAULT LINK */
.sidebar a {
    display: block;
    padding: 12px;
    margin: 10px 0;
    color: white;
    text-decoration: none;
    border-radius: 8px;
    transition: 0.3s;
}

/* HOVER */
.sidebar a:hover {
    background: #00e5ff;
    color: black;
}

/* ACTIVE LINK */
.sidebar a.active {
    background: #00e5ff;
    color: black;
    font-weight: bold;
}

/* =========================
   CONTENT
========================= */
.content {
    margin-left: 270px; /* 220px sidebar width + 25px left padding + 25px right padding */
    padding: 30px;
}

/* TITLE */
.title, h2 {
    font-family: 'Orbitron';
    color: #00e5ff;
}

/* =========================
   CARDS
========================= */
.cards {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 20px;
    margin-bottom: 30px;
}

.card {
    background: rgba(255,255,255,0.08);
    backdrop-filter: blur(12px);
    padding: 20px;
    border-radius: 12px;
    box-shadow: 0 0 20px rgba(0,255,255,0.2);
    text-align: center;
}

.card h3 {
    color: #00e5ff;
    font-size: 26px;
    margin: 0;
    font-family: 'Orbitron';
}

.card p {
    margin: 5px 0 0;
    color: #aaa;
}

/* =========================
   TABLE
========================= */
table {
    width: 100%;
    border-collapse: collapse;
    background: rgba(255,255,255,0.05);
    border-radius: 12px;
    overflow: hidden;
    table-layout: fixed;
    margin-bottom: 30px;
}

th, td {
    padding: 14px 16px;
    border-bottom: 1px solid rgba(255,255,255,0.1);
    text-align: left;
    vertical-align: middle;
    overflow: hidden;
    text-overflow: ellipsis;
    white-space: nowrap;
    color: white;
}

th {
    background: rgba(0,229,255,0.15);
    color: #00e5ff;
}

/* Column widths */
table th:nth-child(1), table td:nth-child(1) { width: 30%; } /* Task */
table th:nth-child(2), table td:nth-child(2) { width: 20%; } /* Assigned By */
table th:nth-child(3), table td:nth-child(3) { width: 15%; } /* Status */
table th:nth-child(4), table td:nth-child(4) { width: 20%; } /* Due Date */
table th:nth-child(5), table td:nth-child(5) { width: 15%; } /* Action */

/* =========================
   STATUS BADGES
========================= */
.status {
    padding: 5px 10px;
    border-radius: 6px;
    font-size: 12px;
    font-weight: bold;
}

.status.pending     { background: #ffb703; color: black; }
.status.in_progress { background: #00b4d8; color: white; }
.status.completed   { background: #00e676; color: black; }

/* =========================
   ICONS
========================= */
.icon {
    font-size: 18px;
    margin: 0 6px;
    text-decoration: none;
    transition: 0.2s;
}

.icon.edit   { color: #00e5ff; }
.icon.delete { color: #ff4757; }

.icon:hover {
    transform: scale(1.2);
}

/* =========================
   BUTTONS
========================= */
button {
    padding: 10px;
    background: #00e5ff;
    border: none;
    border-radius: 8px;
    cursor: pointer;
    font-weight: bold;
}

button:hover {
    background: #00bcd4;
}

/* =========================
   FILTERS
========================= */
.filter {
    padding: 8px 15px;
    border-radius: 20px;
    text-decoration: none;
    color: #00e5ff;
    border: 1px solid #00e5ff;
    font-size: 13px;
    transition: 0.3s;
}

.filter:hover {
    background: #00e5ff;
    color: black;
}

.active-filter {
    background: #00e5ff;
    color: black;
}

/* =========================
   INPUTS
========================= */
.input {
    padding: 10px;
    border-radius: 8px;
    border: 1px solid #00e5ff;
    background: rgba(0,229,255,0.08);
    color: white;
    outline: none;
    transition: 0.3s;
}

.input:focus {
    border-color: #00e5ff;
    box-shadow: 0 0 10px rgba(0,229,255,0.4);
    background: rgba(0,229,255,0.12);
}
</style>