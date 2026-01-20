<style>
    body {
        font-family: Arial, sans-serif;
        background: #f4f6f8;
        padding: 40px;
    }

    .container {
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
        height: 100px;
        padding: 10px;
        margin-top: 8px;
        border: 1px solid #ccc;
        border-radius: 6px;
        resize: none;
    }

    button {
        background: #4f46e5;
        color: white;
        border: none;
        padding: 10px 15px;
        margin-top: 10px;
        border-radius: 6px;
        cursor: pointer;
        width: 100%;
        font-size: 16px;
    }

    button:hover {
        background: #4338ca;
    }

    ul {
        list-style: none;
        padding: 0;
        margin-top: 20px;
    }

    .idea-item {
        background: #f1f5f9;
        padding: 12px;
        margin-bottom: 10px;
        border-radius: 8px;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .idea-text {
        font-size: 15px;
        color: #333;
        max-width: 60%;
        word-break: break-word;
    }

    .actions {
        display: flex;
        gap: 6px;
    }

    .edit-btn {
        text-decoration: none;
        background: #f59e0b;
        color: white;
        padding: 6px 12px;
        border-radius: 5px;
        font-size: 13px;
    }

    .edit-btn:hover {
        background: #d97706;
    }

    .delete-btn {
        text-decoration: none;
        background: #ef4444;
        color: white;
        padding: 6px 12px;
        border-radius: 5px;
        font-size: 13px;
    }

    .delete-btn:hover {
        background: #dc2626;
    }

    .error {
        color: red;
        font-size: 14px;
    }

    .link-btn {
        background: #22c55e;
        margin-top: 15px;
    }

    .link-btn:hover {
        background: #16a34a;
    }
</style>

<div class="container">

    <h1>Ideas Page</h1>

<form action="/ideas" method="POST">
    @csrf

    <label for="idea">Idea</label>
    <textarea name="idea" id="idea"></textarea>

    @error('idea')
        <p class="error">{{ $message }}</p>
    @enderror

    <button>Save</button>
</form>

<ul>
    @forelse ($ideas as $idea)
        <li class="idea-item">

            <span class="idea-text">{{ $idea->description }}</span>

            <div class="actions">
                <a class="edit-btn" href="/edit/{{ $idea->id }}/update">Edit</a>

                <a class="delete-btn" href="#" onclick="event.preventDefault();
                if(confirm('Are you sure?')){
                    document.getElementById('delete-form-{{ $idea->id }}').submit();
                }">
                    Delete
                </a>
            </div>

            <form id="delete-form-{{ $idea->id }}" action="/ideas/{{ $idea->id }}" method="POST" style="display:none;">
                @csrf
                @method('DELETE')
            </form>

        </li>
    @empty
        <p>No ideas yet</p>
    @endforelse
</ul>
    </form>

    <form action="/index" method="GET">
        <button class="link-btn">Go to Index Page</button>
    </form>

</div>
