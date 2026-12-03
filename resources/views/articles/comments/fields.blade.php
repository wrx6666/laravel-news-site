@csrf

@php($oldBody = old('body', $body))

<div class="form-field">
    <label for="comment-body">Текст комментария</label>
    <textarea id="comment-body" name="body" rows="4" maxlength="2000" required
        @error('body') aria-invalid="true" aria-describedby="comment-error" @enderror>{{ is_string($oldBody) ? $oldBody : '' }}</textarea>
    @error('body')
        <p class="field-error" id="comment-error">{{ $message }}</p>
    @enderror
</div>
