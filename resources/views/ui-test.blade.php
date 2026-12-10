<x-layout>
    <h1 class="text-2xl font-bold mb-4">daisyUI компоненти</h1>

    <select class="select mb-4" onchange="document.documentElement.setAttribute('data-theme', this.value)">
        <option>light</option>
        <option>dark</option>
        <option>cupcake</option>
        <option>retro</option>
    </select>

    <div class="mb-4 space-x-2">
        <button class="btn">Button</button>
        <button class="btn btn-primary">Primary</button>
        <button class="btn btn-secondary">Secondary</button>
        <button class="btn btn-error">Error</button>
    </div>

    <div class="card bg-base-200 mb-4">
        <div class="card-body">
            <h2 class="card-title">Card</h2>
            <p>Текст у картці.</p>
            <div class="card-actions">
                <button class="btn btn-primary">Дія</button>
            </div>
        </div>
    </div>

    <input type="text" placeholder="Input" class="input mb-4">

    <div class="alert alert-success mb-4">Alert: усе добре!</div>

    <button class="btn" onclick="my_modal.showModal()">Відкрити modal</button>
    <dialog id="my_modal" class="modal">
        <div class="modal-box">
            <h3 class="text-lg font-bold">Modal</h3>
            <p class="py-4">Це модальне вікно.</p>
            <form method="dialog"><button class="btn">Закрити</button></form>
        </div>
    </dialog>
</x-layout>
