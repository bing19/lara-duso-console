@if($errors->any())
    <div class="alert alert-danger">
        <ul class="mb-0">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<div class="form-group">
    <label for="product_id">Товар</label>
    <select id="product_id" name="product_id" class="form-control js-select2" required>
        <option value="">Выберите товар</option>
        @foreach($products as $product)
            <option value="{{ $product->id }}" {{ (string) old('product_id', $review->product_id ?? '') === (string) $product->id ? 'selected' : '' }}>
                {{ $product->title }} ({{ $product->link }})
            </option>
        @endforeach
    </select>
</div>

<div class="form-group">
    <label for="user_name">Имя автора</label>
    <input id="user_name" type="text" name="user_name" class="form-control" maxlength="55" value="{{ old('user_name', $review->user_name ?? '') }}">
</div>

<div class="form-group">
    <label for="user_email">Email</label>
    <input id="user_email" type="email" name="user_email" class="form-control" maxlength="125" value="{{ old('user_email', $review->user_email ?? '') }}">
</div>

<div class="form-group">
    <label for="message">Текст отзыва</label>
    <textarea id="message" name="message" class="form-control" rows="6" maxlength="1255">{{ old('message', $review->message ?? '') }}</textarea>
</div>

<div class="form-group">
    <label for="stars">Оценка</label>
    <select id="stars" name="stars" class="form-control" required>
        @for($star = 1; $star <= 5; $star++)
            <option value="{{ $star }}" {{ (int) old('stars', $review->stars ?? 5) === $star ? 'selected' : '' }}>{{ $star }} из 5</option>
        @endfor
    </select>
</div>

<div class="form-group mb-0">
    <div class="custom-control custom-checkbox custom-control-primary">
        <input id="is_active" type="checkbox" name="is_active" class="custom-control-input" {{ (int) old('is_active', $review->is_active ?? 0) === 1 ? 'checked' : '' }}>
        <label class="custom-control-label" for="is_active">Опубликовать сразу</label>
    </div>
</div>
