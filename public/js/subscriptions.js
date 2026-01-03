class SubscriptionHandler {

    constructor() {
        this.cacheDOM();
        this.listenForEvents()
    }

    cacheDOM() {

        this.searchBtn = document.querySelector('#filterSearch-btn')
        this.optionType = document.querySelector('#Type')
        this.optionStatus = document.querySelector('#Status')
        this.optionExecution = document.querySelector('#Execution')
        this.tbody = document.querySelector('#table-body')
    }

    listenForEvents() {

        this.searchBtn.addEventListener('click', (e) => this.filterData(e));

    }

    async filterData(e) {

        e.preventDefault();
        const type = this.optionType.value
        const status = this.optionStatus.value
        const deploymentType = this.optionExecution?.value ?? ""
        const id = window.location.pathname.split('/')[2];
        const searchType = new URLSearchParams(window.location.search)
        
        let response = await fetch(`/user/filter/${searchType.get('type')}?id=${id}&type=${type}&status=${status}&deploymentType=${deploymentType}`,{
            method: 'GET'
        })

        if(!response.ok) {
            throw new Error(await response.json())
        }

        let data = await response.text()

        if(data) {
            this.tbody.innerHTML = data
        }

    }


}

document.addEventListener('DOMContentLoaded', new SubscriptionHandler())