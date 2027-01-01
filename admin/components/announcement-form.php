<form class="admin-announcement-form" method="post">
    <h2>አዲስ ማስታወቂያ</h2>
    <label class="admin-announcement-field">
        <span>ርዕስ</span>
        <input type="text" name="title" maxlength="255" required value="<?= htmlspecialchars($title) ?>" placeholder="የማስታወቂያው ርዕስ">
    </label>
    <label class="admin-announcement-field">
        <span>መልእክት</span>
        <textarea name="body" rows="6" required placeholder="ዝርዝር መልእክት..."><?= htmlspecialchars($body) ?></textarea>
    </label>
    <label class="admin-announcement-field">
        <span>ለማን</span>
        <select name="course_id">
            <option value="">ሁሉም ተማሪዎች</option>
            <?php foreach ($courses as $course): ?>
                <option value="<?= (int) $course['id'] ?>"<?= $courseId === (string) $course['id'] ? ' selected' : '' ?>><?= htmlspecialchars($course['title']) ?> ተማሪዎች</option>
            <?php endforeach; ?>
        </select>
    </label>
    <fieldset class="admin-announcement-field">
        <legend>የማስታወቂያ ቀን (ኢትዮጵያ)</legend>
        <div class="admin-announcement-date">
            <select name="ethiopian_day" required>
                <option value="">ቀን</option>
                <?php for ($day = 1; $day <= 30; $day++): ?>
                    <option value="<?= $day ?>"<?= $ethiopianDate['day'] === (string) $day ? ' selected' : '' ?>><?= $day ?></option>
                <?php endfor; ?>
            </select>
            <select name="ethiopian_month" required>
                <option value="">ወር</option>
                <?php foreach ($ethiopianMonths as $index => $month): ?>
                    <option value="<?= $index + 1 ?>"<?= $ethiopianDate['month'] === (string) ($index + 1) ? ' selected' : '' ?>><?= htmlspecialchars($month) ?></option>
                <?php endforeach; ?>
            </select>
            <select name="ethiopian_year" required>
                <option value="">ዓመት</option>
                <?php for ($year = 2019; $year <= $currentEthiopianYear + 10; $year++): ?>
                    <option value="<?= $year ?>"<?= $ethiopianDate['year'] === (string) $year ? ' selected' : '' ?>><?= $year ?></option>
                <?php endfor; ?>
            </select>
        </div>
    </fieldset>
    <button type="submit" name="save_announcement" value="1"><?= getIcon('bell') ?><span>ለጥፍ</span></button>
</form>
