<form action="/admin/create" method="POST">
    <div>
        <label for="title">Заголовок:</label>
        <input type="text" name="title" id="title" required>
    </div>
    <div>
        <label for="slug">Короткая фраза для url:</label>
        <input type="text" name="slug" id="slug" placeholder="moy-post" required>
    </div>
    <div>
        <label for="content">Контент:</label>
        <textarea name="content" id="content" cols="30" rows="10" placeholder="Текст вашего поста..." required></textarea>
    </div>
    <div>
        <label for="category">Категория:</label>
        <select name="category" id="category" required>
            <option value="" disabled selected>--Пожалуйста, выберите вариант--</option>
            <option value="code">Code</option>
            <option value="devlog">Devlog</option>
            <option value="mechanics">Mechanics</option>
            <option value="world">World</option>
        </select>
    </div>
    <div>
        <label for="date">Дата:</label>
        <input type="date" name="date" id="date" value="<?= date('Y-m-d'); ?>" required>
    </div>
    <button type="submit">Создать пост</button>
</form>



























