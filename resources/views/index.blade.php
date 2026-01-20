<style>
    .list-container {
        max-width: 500px;
        margin: 30px auto;
        background: #ffffff;
        padding: 20px;
        border-radius: 10px;
        box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
    }

    .list-container li {
        list-style: none;
        background: #f8fafc;
        padding: 12px;
        margin-bottom: 8px;
        border-radius: 6px;
        border-left: 5px solid #4f46e5;
        font-size: 15px;
    }

    .empty-msg {
        text-align: center;
        color: #888;
    }
</style>

<div class="list-container">

    <form action="/index" method="POST">
        @csrf

        @forelse ($ideas as $idea)
            <li>{{ $idea->description }}</li>
        @empty
            <p class="empty-msg">No ideas yet</p>
        @endforelse

    </form>

</div>
