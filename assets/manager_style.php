<style>
@import url('https://fonts.googleapis.com/css2?family=Orbitron:wght@400;600;700&family=Inter:wght@300;400;600&display=swap');

body{
    margin:0;
    background:#0a0f2c;
    color:white;
    font-family:'Inter', sans-serif;
}

/* GRID BACKGROUND */
body::before{
    content:"";
    position:fixed;
    width:200%;
    height:200%;
    background:
        linear-gradient(rgba(255,255,255,0.05) 1px, transparent 1px),
        linear-gradient(90deg, rgba(255,255,255,0.05) 1px, transparent 1px);
    background-size:50px 50px;
    animation: move 20s linear infinite;
    z-index:-1;
}

@keyframes move{
    0%{transform:translate(0,0);}
    100%{transform:translate(-50px,-50px);}
}

/* =========================
   SIDEBAR
========================= */
.sidebar{
    width:220px;
    height:100vh;
    position:fixed;
    left:0;
    top:0;
    background:rgba(255,255,255,0.08);
    backdrop-filter:blur(12px);
    padding:25px;
    box-shadow:0 0 25px rgba(0,255,255,0.3);
}

.sidebar h2{
    font-family:'Orbitron';
    color:#00e5ff;
    text-align:center;
    margin-bottom:25px;
}

/* NORMAL LINK */
.sidebar a{
    display:block;
    padding:12px;
    margin:10px 0;
    color:white;
    text-decoration:none;
    border-radius:8px;
    transition:0.3s;
}

/* HOVER */
.sidebar a:hover{
    background:#00e5ff;
    color:black;
}

/* ACTIVE PAGE (NEW) */
.sidebar a.active{
    background:#00e5ff;
    color:black;
    font-weight:bold;
}

/* =========================
   CONTENT
========================= */
.content{
    margin-left:240px;
    padding:30px;
}

/* CARDS */
.cards{
    display:grid;
    grid-template-columns: repeat(3, 1fr);
    gap:20px;
    margin-bottom:30px;
}

.card{
    background:rgba(255,255,255,0.08);
    backdrop-filter:blur(12px);
    padding:20px;
    border-radius:12px;
    box-shadow:0 0 20px rgba(0,255,255,0.2);
    text-align:center;
}

.card h3{
    color:#00e5ff;
    font-size:26px;
    margin:0;
}

.card p{
    margin:5px 0 0;
    color:#aaa;
}

/* TABLE */
table{
    width:100%;
    border-collapse:collapse;
    background:rgba(255,255,255,0.05);
    border-radius:12px;
    overflow:hidden;
}

th,td{
    padding:14px;
    border-bottom:1px solid rgba(255,255,255,0.1);
    text-align:left;
}

th{
    background:rgba(0,229,255,0.15);
    color:#00e5ff;
}

/* STATUS BADGES */
.status{
    padding:6px 10px;
    border-radius:6px;
    font-size:12px;
    font-weight:bold;
}

.pending{ background:#ffb703; color:black; }
.in_progress{ background:#00b4d8; color:white; }
.completed{ background:#00e676; color:black; }

/* BUTTON */
button{
    padding:10px;
    background:#00e5ff;
    border:none;
    border-radius:8px;
    cursor:pointer;
    font-weight:bold;
}

button:hover{
    background:#00bcd4;
}

/* ICONS */
.icon {
    font-size: 18px;
    margin: 0 6px;
    text-decoration: none;
    transition: 0.2s;
}

.icon.edit { color: #00e5ff; }
.icon.edit:hover { color: #00bcd4; transform: scale(1.2); }

.icon.delete { color: #ff4757; }
.icon.delete:hover { color: #ff2e2e; transform: scale(1.2); }

/* MODAL */
.modal{
    display:none;
    position:fixed;
    z-index:999;
    left:0;
    top:0;
    width:100%;
    height:100%;
    background:rgba(0,0,0,0.7);
}

.modal-content{
    background:rgba(255,255,255,0.1);
    backdrop-filter:blur(12px);
    width:400px;
    margin:10% auto;
    padding:25px;
    border-radius:12px;
    color:white;
}

.modal-content input,
.modal-content select{
    width:100%;
    padding:10px;
    margin:8px 0;
    background:rgba(255,255,255,0.1);
    border:none;
    color:white;
}

/* CLOSE */
.close{
    float:right;
    font-size:24px;
    cursor:pointer;
    color:#00e5ff;
}

/* INPUT */
.input{
    padding:10px;
    border-radius:10px;
    border:1px solid rgba(0,229,255,0.3);
    background:rgba(255,255,255,0.08);
    color:white;
    outline:none;
}

/* BUTTON */
.btn{
    padding:10px 15px;
    background:#00e5ff;
    border:none;
    border-radius:10px;
    cursor:pointer;
    font-weight:bold;
}

.btn:hover{
    background:#00bcd4;
}

/* FILTER BUTTONS */
.filter{
    padding:8px 15px;
    border-radius:20px;
    text-decoration:none;
    color:#00e5ff;
    border:1px solid #00e5ff;
    font-size:13px;
    transition:0.3s;
}

.filter:hover{
    background:#00e5ff;
    color:black;
}

.active-filter{
    background:#00e5ff;
    color:black;
}
</style>