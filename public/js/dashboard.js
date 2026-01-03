class LandingPageHandler {
    selected = "";

    constructor() {
        this.cacheDOM()
        this.listenForEvents()
        this.searchOption()
        this.alertsTimer()
    }

    cacheDOM() {

        this.searchBtn = document.getElementById('search-btn')
        this.tableContainer = document.getElementById('searchData')
        this.searchField = document.querySelector('#search')
        this.success = document.querySelector('.success')
        this.fail = document.querySelector('.failure')
        this.addUserBtn = document.querySelector('#add-user-btn')
        this.addUserCont = document.querySelector('#add-user-cont')
        this.cancelBtn = document.querySelector('#cancel-btn')
        this.modalCancelBtn = document.querySelector('#modal-cancel-btn')
        this.editBtn = document.querySelectorAll('#__edit-btn')
        this.deleteBtn = document.querySelectorAll('#__delete-btn')
        this.formInput = document.querySelector('#_id')
        this.premissionForm = document.querySelector('dialog')

        // this.searchInput = document.querySelector('#_search');
        // this.searchCont = document.querySelector('#search-cont')
    }


    listenForEvents() {

        this.searchBtn?.addEventListener('click', () => this.btnClick())
        this.addUserBtn?.addEventListener('click', () => this.toggle(this.addUserCont));
        this.cancelBtn?.addEventListener('click', () => this.toggle(this.addUserCont));
        this.modalCancelBtn?.addEventListener('click', () => this.premissionForm.close());
        this.editBtn.forEach((btn) => btn.addEventListener('click', (e) => this.edit(e)))

        // this.searchInput.addEventListener('input', (e) => this.fetchSearchData(e));
    }

    async btnClick() {

        if (this.searchField.value.length <= 0) {
            return alert('Please do not leave search field blank.')
        }

        if (!this.selected) {
            return alert('Please select a Seach In option')
        }

        let response = await fetch(`/${this.selected}/index?id=${this.searchField.value}`, {
            method: 'GET',

        })

        if (!response.ok) {
            throw new Error(await response.json())
        }

        let data = await response.text();

        if (data) {
            this.tableContainer.innerHTML = data
            document.querySelector('#selectedOption').textContent = this.selected
        }

    }

    searchOption() {

        const ele = document.querySelectorAll('input[name=searchOption]')
        ele.forEach(element => {
            element.addEventListener('click', (e) => this.selected = e.target.value);
        });
    }

    alertsTimer() {
        if (this.success || this.fail) {
            setTimeout(() => {
                this.success ? this.success.classList.add('hidden') : "";
                this.fail ? this.fail.classList.add('hidden') : "";

            }, 4000)
        }
    }

    toggle($ele) {
        $ele.classList.contains('hidden') ? $ele.classList.remove('hidden') : $ele.classList.add('hidden');
    }

    edit(e) {
        this.formInput.value = e.target.closest('td').querySelector('#__edit').value;
        this.premissionForm.showModal();

    }

    async fetchSearchData(e) {

        try {
            e.preventDefault();
            let response = await fetch(`/search-data?str=${encodeURIComponent(e.target.value.trim())}`, {
                method: 'GET'
            })

            if (!response.ok) {
                throw new Error(await response.json())
            }

            const data = await response.json()

            if (data) {
                if (data.length === 0) {
                    this.searchCont.classList.add('hidden')
                    return
                }
                this.searchCont.classList.remove('hidden');
                this.searchCont.innerHTML = data.map((item) =>
                    `<a href='/user/${item.id}' class="block border-b border-gray-200">${item.name}</a> `
                ).join(' ')

            }



        } catch (e) {
            console.error(e)

        }
    }

}

document.addEventListener('DOMContentLoaded', () => new LandingPageHandler())