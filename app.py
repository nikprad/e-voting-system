from flask import Flask, render_template, request, redirect, session
import sqlite3

app = Flask(__name__)
app.secret_key = "secret123"

# DB Connection
def get_db():
    conn = sqlite3.connect("database.db")
    conn.row_factory = sqlite3.Row
    return conn

# Home Page
@app.route("/")
def home():
    return render_template("index.html")

# Login Page
@app.route("/login", methods=["GET", "POST"])
def login():
    if request.method == "POST":
        user = request.form["user"]
        password = request.form["password"]

        db = get_db()
        voter = db.execute("SELECT * FROM voters WHERE user=? AND password=?", (user, password)).fetchone()

        if voter:
            session["user"] = user
            return redirect("/vote")
        else:
            return "Invalid Login"

    return render_template("login.html")

# Voting Page
@app.route("/vote", methods=["GET", "POST"])
def vote():
    if "user" not in session:
        return redirect("/login")

    db = get_db()

    if request.method == "POST":
        candidate_id = request.form["candidate"]

        # check already voted
        voted = db.execute("SELECT voted FROM voters WHERE user=?", (session["user"],)).fetchone()

        if voted["voted"] == 1:
            return "You already voted!"

        # store vote
        db.execute("INSERT INTO votes (candidate_id) VALUES (?)", (candidate_id,))
        db.execute("UPDATE voters SET voted=1 WHERE user=?", (session["user"],))
        db.commit()

        return redirect("/success")

    candidates = db.execute("SELECT * FROM candidates").fetchall()
    return render_template("vote.html", candidates=candidates)

# Success Page
@app.route("/success")
def success():
    return render_template("success.html")

# Run
if __name__ == "__main__":
    app.run(debug=True)