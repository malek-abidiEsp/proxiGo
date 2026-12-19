
<?php
$old = $old ?? [];
$errors = $errors ?? [];
$event = $event ?? null;
$isEdit = !empty($event);
$formAction = $isEdit ? 'event_update' : 'event_create';
$formTitle = $isEdit ? 'Edit Event' : 'Create an Event';
$submitLabel = $isEdit ? 'Save Changes' : 'Create Event';

$values = [
    'titre' => $old['titre'] ?? $event['titre'] ?? '',
    'description' => $old['description'] ?? $event['description'] ?? '',
    'date_debut' => $old['date_debut'] ?? (!empty($event['date_debut']) ? date('Y-m-d\TH:i', strtotime($event['date_debut'])) : ''),
    'date_fin' => $old['date_fin'] ?? (!empty($event['date_fin']) ? date('Y-m-d\TH:i', strtotime($event['date_fin'])) : ''),
    'lieu' => $old['lieu'] ?? $event['lieu'] ?? '',
    'ville' => $old['ville'] ?? $event['ville'] ?? '',
    'categorie' => $old['categorie'] ?? $event['categorie'] ?? '',
    'capacite_max' => $old['capacite_max'] ?? $event['capacite_max'] ?? '50'
];
?>

<style>
.event-form-page {
    width: min(92%, 750px);
    margin: 45px auto;
}
.event-form-page h1 {
    color: #fff;
    margin-bottom: 10px;
}
.event-form-page .subtitle {
    color: #9993a8;
    margin-bottom: 25px;
}
.event-form {
    display: flex;
    flex-direction: column;
    gap: 17px;
    padding: 28px;
    background: #0b0c17;
    border: 1px solid #252238;
    border-radius: 14px;
}
.event-form .form-group {
    display: flex;
    flex-direction: column;
    gap: 8px;
}
.event-form label {
    color: #dad4de;
    font-weight: 600;
}
.event-form input,
.event-form textarea,
.event-form select {
    width: 100%;
    padding: 12px 14px;
    background: #040404;
    color: #e5e5e5;
    border: 1px solid #29263a;
    border-radius: 8px;
}
.event-form textarea {
    min-height: 120px;
    resize: vertical;
}
.event-form input:focus,
.event-form textarea:focus,
.event-form select:focus {
    outline: none;
    border-color: #937aff;
}
.event-form .form-row {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 16px;
}
.event-form button {
    padding: 13px;
    margin-top: 8px;
    background: #937aff;
    color: white;
    border: none;
    border-radius: 8px;
    font-weight: 600;
    cursor: pointer;
}
.event-form button:hover {
    background: #4d36d0;
}
.event-form .back-link {
    color: #b5a3ff;
    text-align: center;
    text-decoration: none;
}
.event-errors {
    padding: 14px 18px;
    margin-bottom: 18px;
    background: #351818;
    color: #ff7777;
    border-radius: 8px;
}
.event-note {
    padding: 12px 15px;
    background: #252044;
    color: #c8bcff;
    border-radius: 8px;
    font-size: 13px;
}
@media(max-width: 600px) {
    .event-form .form-row {
        grid-template-columns: 1fr;
    }
    .event-form {
        padding: 20px;
    }
}
</style>

<div class="event-form-page">
    <h1><?= $formTitle ?></h1>
    <p class="subtitle">
        <?= $isEdit ? 'Update your event information.' : 'Share your event with the ProxiGo community.' ?>
    </p>

    <?php if (!empty($errors)): ?>
        <div class="event-errors">
            <?php foreach ($errors as $error): ?>
                <p><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></p>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

    <form
    class="event-form"
    novalidate
    method="POST"
    enctype="multipart/form-data"
    action="index.php?action=<?= $formAction ?>"
>
        <input
            type="hidden"
            name="csrf_token"
            value="<?= htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8') ?>"
        >

        <?php if ($isEdit): ?>
            <input type="hidden" name="id_evenement" value="<?= (int) $event['id'] ?>">
        <?php endif; ?>

        <div class="form-group">
            <label for="titre">Event title</label>
            <input
                type="text"
                id="titre"
                name="titre"
                minlength="3"
                maxlength="150"
                value="<?= htmlspecialchars($values['titre'], ENT_QUOTES, 'UTF-8') ?>"
                required
            >
            <small class="field-error" data-error-for="titre"></small>
        </div>

        <div class="form-group">
            <label for="description">Description</label>
            <textarea
                id="description"
                name="description"
                maxlength="10000"
            ><?= htmlspecialchars($values['description'], ENT_QUOTES, 'UTF-8') ?></textarea>
        </div>

        <div class="form-row">
            <div class="form-group">
                <label for="date_debut">Start date</label>
                <input
                    type="datetime-local"
                    id="date_debut"
                    name="date_debut"
                    value="<?= htmlspecialchars($values['date_debut'], ENT_QUOTES, 'UTF-8') ?>"
                    required
                >
                <small class="field-error" data-error-for="date_debut"></small>
            </div>

            <div class="form-group">
                <label for="date_fin">End date</label>
                <input
                    type="datetime-local"
                    id="date_fin"
                    name="date_fin"
                    value="<?= htmlspecialchars($values['date_fin'], ENT_QUOTES, 'UTF-8') ?>"
                    required
                >
                <small class="field-error" data-error-for="date_fin"></small>
            </div>
        </div>

        <div class="form-row">
            <div class="form-group">
                <label for="lieu">Location</label>
                <input
                    type="text"
                    id="lieu"
                    name="lieu"
                    minlength="2"
                    maxlength="255"
                    value="<?= htmlspecialchars($values['lieu'], ENT_QUOTES, 'UTF-8') ?>"
                    required
                >
                <small class="field-error" data-error-for="lieu"></small>
            </div>

            <div class="form-group">
                <label for="ville">City</label>
                <input
                    type="text"
                    id="ville"
                    name="ville"
                    maxlength="100"
                    value="<?= htmlspecialchars($values['ville'], ENT_QUOTES, 'UTF-8') ?>"
                >
                <small class="field-error" data-error-for="capacite_max"></small>
            </div>
        </div>

        <div class="form-row">
            <div class="form-group">
                <label for="categorie">Category</label>
                <select id="categorie" name="categorie" required>
                    <option value="">Choose a category</option>
                    <?php
                    $categories = [
                        'Technologie',
                        'Formation',
                        'Culture',
                        'Sport',
                        'Business',
                        'Autre'
                    ];
                    ?>
                    <?php foreach ($categories as $category): ?>
                        <option
                            value="<?= htmlspecialchars($category, ENT_QUOTES, 'UTF-8') ?>"
                            <?= $values['categorie'] === $category ? 'selected' : '' ?>
                        >
                            <?= htmlspecialchars($category, ENT_QUOTES, 'UTF-8') ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="form-group">
                <label for="capacite_max">Maximum capacity</label>
                <input
                    type="number"
                    id="capacite_max"
                    name="capacite_max"
                    min="1"
                    max="100000"
                    value="<?= htmlspecialchars((string) $values['capacite_max'], ENT_QUOTES, 'UTF-8') ?>"
                    required
                >
            </div>
        </div>

        <?php if (!$isEdit): ?>
            <div class="event-note">
                Your event will first be saved as a draft. An administrator must publish it before users can register.
            </div>
        <?php endif; ?>
            <div class="form-group">
    <label for="image">Event Image</label>

    <?php if ($isEdit && !empty($event['image'])): ?>
        <img
            src="<?= htmlspecialchars($event['image'], ENT_QUOTES, 'UTF-8') ?>"
            alt="Current event image"
            style="width: 180px; height: 120px; object-fit: cover; border-radius: 10px; display: block; margin-bottom: 12px;"
        >
    <?php endif; ?>

    <input
        type="file"
        id="image"
        name="image"
        accept="image/jpeg,image/png,image/webp"
    >
<small class="field-error" data-error-for="image"></small>
    <small>JPG, PNG or WEBP — Maximum size: 5 MB.</small>
</div>
        <button type="submit"><?= $submitLabel ?></button>

        <a class="back-link" href="index.php?action=<?= $isEdit ? 'my_events' : 'events' ?>">
            Back
        </a>
    </form>
</div>

<script src="assets/event-validation.js" defer></script>
