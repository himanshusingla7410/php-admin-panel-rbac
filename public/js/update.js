class UpdateHandler {

    constructor() {
        this.cacheDOM()
        this.listenForEvents()
    }

    cacheDOM() {
        this.form = document.querySelector('#role-updation-form')
        this.selectedRole = document.querySelector('#role')
        this.success = document.querySelector('.success')
        this.failure = document.querySelector('.failure')

    }

    listenForEvents() {
        this.form.addEventListener('submit', (e) => this.update(e))
    }

    async update(e) {

        e.preventDefault()
        const id = document.querySelector('#user_id').value
        const formData = new FormData();
        formData.append('role', this.selectedRole.value);
        formData.append('_id', id);
        formData.append('_method', 'PATCH');
        try {

            const response = await fetch('/user/update', {
                method: 'POST',
                body: formData

            })

            if (!response.ok) {
                throw new Error(await response.text())

            }

            const data = await response.json()
            if (data) {
                this.alert('success', 'User role updated successfully!')
                setTimeout(()=> {
                    window.location.reload();
            },1000)
            }

        } catch (e) {
            this.alert('failure', 'Oops! Something went wrong.')
            console.error(e)
        }


    }

    alert(status, message) {
        const ele = status === 'success' ? this.success : this.failure
        ele.textContent = message
        ele.classList.remove('hidden')
    }

}

document.addEventListener('DOMContentLoaded', new UpdateHandler());