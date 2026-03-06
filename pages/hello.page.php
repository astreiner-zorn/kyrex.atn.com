<form method="POST" class="p-3 d-flex flex-column" data-controller="hello">
    <div class="mb-3">
        <input type="text" class="form-control" name="formInput" data-hello-target="formInput" placeholder="Bitte gib deinen Namen ein:" required>
    </div>
    <div data-hello-target="outputName"></div>
</form>