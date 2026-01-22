<style>
    body {
        font-family: Arial, sans-serif;
        background: #f4f6f8;
        padding: 40px;
    }

    .card {
        max-width: 500px;
        margin: auto;
        background: white;
        padding: 25px;
        border-radius: 10px;
        box-shadow: 0 0 10px rgba(0, 0, 0, .1);
    }

    h2 {
        text-align: center;
        color: #333;
        margin-bottom: 15px;
    }

    .idea-box {
        background: #f1f5f9;
        padding: 15px;
        border-radius: 8px;
        color: #333;
        font-size: 15px;
        line-height: 1.6;
    }

    .back-btn {
        display: block;
        margin-top: 20px;
        text-align: center;
        background: #4f46e5;
        color: white;
        padding: 10px;
        border-radius: 6px;
        text-decoration: none;
    }

    .back-btn:hover {
        background: #4338ca;
    }
</style>

<div class="card">

    <h2>Idea Details</h2>

    <div class="idea-box">
        {{ $idea->description }}
    </div>

    <a href="/ideas" class="back-btn">⬅ Back to Ideas</a>

</div>
