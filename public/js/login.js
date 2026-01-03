class LoginHandler {

    constructor() {
        this.cacheDOM()

    }

    cacheDOM() {
        this.email = document.querySelector('#email')
        this.password = document.querySelector('#password')
        this.btn = document.querySelector('#signIn-btn')
    }

    listenForEvents() {
        this.btn.addEventListener('click', this.login());
    }

    async login() {
        try{

            const response = await fetch('/', {
                method: 'POST',
                headers:{
                    'Content-Type': 'application/json'
                },
                body: JSON.stringify({
                    'email': this.email,
                    'password': this.password
                })
            })
            
            if(!response.ok){
                throw new Error(await response.json() )
            }
            
            const data = await response.json()
            
            if(data){
                console.log('ok')
            }
        } catch (e) {
            console.error('Error'+ e);
        }
    }

}

document.addEventListener('DOMContentLoaded', new LoginHandler());