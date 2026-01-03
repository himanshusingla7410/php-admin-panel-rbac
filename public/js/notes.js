class NoteHandler {

    constructor() {
        this.cacheDOM()
        this.listenForEvents()
    }

    cacheDOM() {
        this.btn = document.querySelector('#addNote-btn')
        this.container = document.querySelector('#notes-cont')
        this.notes = document.querySelector('#notes')
        this.note = ""
    }

    listenForEvents() {
        this.btn.addEventListener('click', (e) => this.get(e));
        this.notes.addEventListener('change', (e) => {
            this.note = e.target.value
            e.target.value = ""
        })

    }

    async get(e) {


        const id = document.querySelector('#user_id').value

        let response = await fetch(`/notes/create?id=${id}&notes=${this.note}`, {
            method: 'GET',

        })

        if (!response.ok) {
            throw new Error(await response.json())
        }

        const data = await response.text()

        if (data) {
            this.notes.value = ""
            this.container.innerHTML = data
        }

    }



}

document.addEventListener('DOMContentLoaded', new NoteHandler())