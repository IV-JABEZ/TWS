<?php
// manager_style.php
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
    background-size: 60px 40px;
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
    backdrop-filter: blur(20px);
    padding: 25px;
    box-sizing: border-box;
    box-shadow: 0 0 25px rgba(0,229,255,0.3);
}

.sidebar h2 {
    font-family: 'Orbitron';
    color: #00e5ff;
    text-align: center;
    margin-bottom: 25px;
}

/* NORMAL LINK */
.sidebar a {
    display: block;
    padding: 12px;
    margin: 10px 0;
    color: white;
    text-decoration: none;
    border-radius: 8px;
    transition: 0.2s;
}

/* HOVER */
.sidebar a:hover {
    background: #00e5ff;
    color: black;
}

/* ACTIVE PAGE */
.sidebar a.active {
    background: #00e5ff;
    color: black;
    font-weight: bold;
}

/* =========================
   CONTENT
========================= */
.content {
    margin-left: 270px; /* 220px sidebar + 25px padding each side */
    padding: 30px;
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
    background: #00e5ff;
    color: black;
    font-family: 'Inter', sans-serif;
    font-weight: 600;
}

/* Column widths */
table th:nth-child(1), table td:nth-child(1) { width: 5%;  } /* ID */
table th:nth-child(2), table td:nth-child(2) { width: 25%; } /* Task */
table th:nth-child(3), table td:nth-child(3) { width: 18%; } /* Employee */
table th:nth-child(4), table td:nth-child(4) { width: 13%; } /* Status */
table th:nth-child(5), table td:nth-child(5) { width: 12%; } /* Due */
table th:nth-child(6), table td:nth-child(6) { width: 12%; } /* File */
table th:nth-child(7), table td:nth-child(7) { width: 15%; text-align: center; } /* Action */

/* Action column — center header and cell content */
table th:last-child {
    text-align: center;
    color: black;
}

table td:last-child {
    text-align: center;
    vertical-align: middle;
    white-space: nowrap;
}

/* Keep icons inline and evenly spaced */
table td:last-child .icon {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    width: 30px;
    height: 30px;
    border-radius: 6px;
    font-size: 15px;
    margin: 0 3px;
    transition: 0.2s;
    vertical-align: middle;
}

table td:last-child .icon.edit {
    background: rgba(0,229,255,0.12);
    color: #00e5ff;
}

table td:last-child .icon.edit:hover {
    background: rgba(0,229,255,0.25);
    transform: scale(1.1);
}

table td:last-child .icon.delete {
    background: rgba(255,71,87,0.12);
    color: #ff4757;
}

table td:last-child .icon.delete:hover {
    background: rgba(255,71,87,0.25);
    transform: scale(1.1);
}

/* =========================
   STATUS BADGES
========================= */
.status {
    display: inline-block;
    padding: 4px 10px;
    border-radius: 6px;
    font-size: 11px;
    font-weight: bold;
    white-space: nowrap;
}

.pending     { background: #ffb703; color: black; }
.in_progress { background: #00b4d8; color: white; }
.completed   { background: #00e676; color: black; }

/* =========================
   FILE PREVIEW
========================= */
.preview {
    width: 40px;
    height: 40px;
    object-fit: cover;
    border-radius: 6px;
    border: 1px solid rgba(0,229,255,0.3);
}

/* =========================
   ICONS
========================= */
.icon {
    font-size: 16px;
    margin: 0 5px;
    text-decoration: none;
    transition: 0.2s;
    display: inline-block;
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

.btn {
    padding: 10px 15px;
    background: #00e5ff;
    border: none;
    border-radius: 10px;
    cursor: pointer;
    font-weight: bold;
    text-decoration: none;
    display: inline-block;
    color: black;
}

.btn:hover {
    background: #00bcd4;
}

/* =========================
   INPUT
========================= */
.input {
    padding: 10px;
    border-radius: 10px;
    border: 1px solid rgba(0,229,255,0.3);
    background: rgba(255,255,255,0.08);
    color: white;
    outline: none;
    transition: 0.3s;
}

.input:focus {
    border-color: #00e5ff;
    box-shadow: 0 0 10px rgba(0,229,255,0.4);
    background: rgba(0,229,255,0.12);
}

/* =========================
   FILTER BUTTONS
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
   MODAL
========================= */
.modal {
    position: fixed;
    z-index: 999;
    left: 0;
    top: 0;
    width: 100%;
    height: 100%;
    background: rgba(0,0,0,0.7);
    display: flex;
    align-items: center;
    justify-content: center;
}

.modal-content {
    background: rgba(15, 20, 60, 0.95);
    backdrop-filter: blur(16px);
    width: 440px;
    padding: 30px;
    border-radius: 14px;
    border: 1px solid rgba(0,229,255,0.25);
    color: white;
    position: relative;
}

.modal-content h3 {
    font-family: 'Orbitron';
    color: #00e5ff;
    margin: 0 0 20px;
}

.modal-content input,
.modal-content select {
    width: 100%;
    padding: 10px 12px;
    margin: 8px 0;
    background: rgba(255,255,255,0.08);
    border: 1px solid rgba(0,229,255,0.25);
    border-radius: 8px;
    color: white;
    outline: none;
    box-sizing: border-box;
    transition: 0.3s;
}

.modal-content input:focus,
.modal-content select:focus {
    border-color: #00e5ff;
    box-shadow: 0 0 8px rgba(0,229,255,0.3);
}

.modal-content select option {
    background: #0a0f2c;
}

.modal-content label {
    font-size: 12px;
    color: #aaa;
    margin-top: 6px;
    display: block;
}

/* CLOSE */
.close {
    position: absolute;
    top: 16px;
    right: 20px;
    font-size: 22px;
    cursor: pointer;
    color: #00e5ff;
    line-height: 1;
}

.close:hover {
    color: white;
}
</style>