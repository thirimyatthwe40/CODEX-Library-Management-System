/* RESET */
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

/* BODY & BACKGROUND */
body {
    font-family: 'Georgia', serif;
    background-color: #2f2b28;
    color: #fdf6e3;
    line-height: 1.6;
    background-image: url('https://www.transparenttextures.com/patterns/paper-fibers.png');
    background-repeat: repeat;
    background-size: auto;
}

/* HEADER */
header {
    position: sticky;
    top: 0;
    z-index: 1000;
    backdrop-filter: blur(8px);
    background-color: rgba(59, 54, 46, 0.95);
    color: #fdf6e3;
    padding: 20px 40px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    border-bottom: 2px solid #8b7e74;
    box-shadow: 0 4px 6px rgba(0,0,0,0.4);
}

header h1 {
    font-size: 30px;
    color: #fff0d6;
}

header img {
    border-radius: 10px;
}

nav a {
    margin-left: 20px;
    text-decoration: none;
    color: #dec8a0;
    font-weight: bold;
    font-size: 16px;
    transition: color 0.3s;
}

nav a:hover {
    color: #ffffff;
}

/* MAIN */
main {
    max-width: 900px;
    margin: 40px auto;
    background-color: #3e3a34;
    padding: 40px;
    border-radius: 16px;
    box-shadow: 0 0 20px rgba(0,0,0,0.4);
}

/* HEADINGS */
h2 {
    font-size: 26px;
    margin-bottom: 20px;
    color: #fdf6e3;
}

/* FORMS */
form input,
form select,
form textarea {
    width: 100%;
    padding: 12px 16px;
    margin-bottom: 20px;
    border: none;
    border-radius: 12px;
    font-family: 'Georgia', serif;
    font-size: 16px;
    background-color: #fdf6e3;
    color: #333;
    box-shadow: inset 0 2px 4px rgba(0,0,0,0.2);
}

form input:focus,
form select:focus,
form textarea:focus {
    outline: 2px solid #8b7e74;
    background-color: #fff;
}

/* BUTTONS */
button {
    background-color: #6c584c;
    color: #fff;
    padding: 12px 24px;
    font-size: 16px;
    border: none;
    border-radius: 20px;
    cursor: pointer;
    font-weight: bold;
    transition: background-color 0.3s, transform 0.2s;
    box-shadow: 0 4px 6px rgba(0,0,0,0.3);
}

button:hover {
    background-color: #5a4a3c;
    transform: translateY(-2px);
}

/* TABLES */
table {
    width: 100%;
    border-collapse: collapse;
    background-color: #4a443d;
    color: #fff;
    margin-top: 20px;
    border-radius: 12px;
    overflow: hidden;
    box-shadow: 0 2px 5px rgba(0,0,0,0.4);
}

table th, table td {
    padding: 16px;
    border: 1px solid #666;
    text-align: left;
}

table th {
    background-color: #5c524e;
}

/* DASHBOARD CARDS */
.card-container {
    display: flex;
    justify-content: center;
    flex-wrap: wrap;
    gap: 25px;
    margin-top: 30px;
}

.card {
    position: relative;
    background-color: #574d45;
    color: #fffaf0;
    padding: 20px 25px;
    border-radius: 16px;
    text-decoration: none;
    font-weight: bold;
    width: 220px;
    text-align: center;
    box-shadow: 0 6px 10px rgba(0,0,0,0.3);
    transition: transform 0.3s ease, box-shadow 0.3s ease;
}

.card::before {
    content: "";
    position: absolute;
    top: -10px;
    left: -10px;
    width: 100%;
    height: 100%;
    background-color: #00000011;
    border-radius: 16px;
    filter: blur(10px);
    opacity: 0;
    transition: opacity 0.4s ease;
    z-index: -1;
}

.card:hover::before {
    opacity: 1;
}

.card:hover {
    transform: rotate(-1deg) scale(1.03);
    box-shadow: 0 8px 20px rgba(0,0,0,0.4);
}

/* FOOTER */
footer {
    text-align: center;
    padding: 20px;
    font-size: 14px;
    color: #b8b8b8;
    background-color: #3b362e;
}
html, body {
    overflow-x: hidden;
}
