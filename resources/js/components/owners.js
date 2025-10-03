document.addEventListener('alpine:init', () => {
    Alpine.data('owners', () => ({
        responseMessage: null,
        notify_via: '',
        notify_value: '',
        user: '',

        async setSession(id, name, email, phone, notify_via) {
    
            this.notify_via = notify_via
            this.notify_value
            this.user = name
            if(notify_via === 'SMS') {
                this.notify_value = phone
            } else if(notify_via === 'E-mail') {
                this.notify_value = email
            } else {
               this.notify_value = notify_via
            }
    
            const data = {
                sessionKey: id 
            };
    
            try {
                const response = await fetch('../../includes/sys-admin/estate/setEstateToDelete.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type' : 'application/json'
                    },
                    body: JSON.stringify(data)
                });
    
                const result = await response.text();
                this.responseMessage = result;
               
            } catch(error) {
                this.responseMesssage = 'Error:' + error.message;
            }
        }
    }))
})


