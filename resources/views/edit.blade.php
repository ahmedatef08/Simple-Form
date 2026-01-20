<style>
    body {
        font-family: Arial, sans-serif;
        background: #f4f6f8;
        padding: 40px;
    }

    .edit-container {
        max-width: 500px;
        margin: auto;
        background: white;
        padding: 25px;
        border-radius: 10px;
        box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
    }

    h1 {
        text-align: center;
        margin-bottom: 20px;
        color: #333;
    }

    label {
        font-weight: bold;
        color: #555;
    }

    textarea {
        width: 100%;
        height: 120px;
        padding: 10px;
        margin-top: 8px;
        border: 1px solid #ccc;
        border-radius: 6px;
        resize: none;
    }

    button {
        background: #f59e0b;
        color: white;
        border: none;
        padding: 10px;
        margin-top: 15px;
        border-radius: 6px;
        cursor: pointer;
        width: 100%;
        font-size: 16px;
    }

    button:hover {
        background: #d97706;
    }
</style>

<div class="edit-container">

    <h1>Edit Idea</h1>

    <form action="/ideas/{{ $idea->id }}" method="POST">
        @csrf
        @method('PATCH')

        <label for="idea">Idea</label>

        <textarea name="idea" id="idea">{{ $idea->description }}</textarea>

        <button>Update</button>
    </form>

</div>
