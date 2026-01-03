class PaginationHandler {

    constructor() {
        this.cacheDOM();
        this.listenForEvents()
        console.log($tables);

    }

    cacheDOM() {
        this.entriesNum = document.querySelectorAll('#show-entries')
    }

    listenForEvents() {
        this.entriesNum?.forEach((tag) => {
            tag.addEventListener('change', (e) => console.log(e.target.value))
        })
    }


}

document.addEventListener('DOMContentLoaded', new PaginationHandler())  