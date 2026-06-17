<h2>Delete Party</h2>

<p>Name: {{ $party->full_name }}</p>
<p>Phone: {{ $party->phone_no }}</p>
<p>Address: {{ $party->address }}</p>

<form action="{{ route('deleteParty', $party->id) }}" method="POST">
    @csrf
    @method('DELETE')
    <button type="submit">
        Confirm Delete
    </button>
</form>