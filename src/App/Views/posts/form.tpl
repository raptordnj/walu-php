@if (!empty($errors))
  <div class="errors">
    @foreach ($errors as $fieldErrors)
      @foreach ($fieldErrors as $message)
        <div>{{ $message }}</div>
      @endforeach
    @endforeach
  </div>
@endif

<form method="post" action="{{ $action }}">
  <input class="form-control" type="text" name="title" placeholder="Title" value="{{ $old['title'] ?? $post['title'] ?? '' }}">
  <textarea class="form-control" name="body" rows="6" placeholder="Body">{{ $old['body'] ?? $post['body'] ?? '' }}</textarea>
  <button class="button" type="submit">Save</button>
</form>
