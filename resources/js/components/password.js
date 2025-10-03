document.addEventListener('alpine:init', () => {
    Alpine.data('password', () => ({
        hideConfirmPassword: true,
        hidePassword: true,
        hideNewPassword: true,
        hideConfirmPassword: true,
        error: false,
        password: null,
        confirm_password: null,
        hasError() {
    
            return this.error = this.password !== this.confirm_password
        }, 

        generatePassword() {
            const length = 10;
            const characters = 'ABCDEFGHIJKLMNOPQRSTUVWXYZabcdefghijklmnopqrstuvwxyz0123456789!@#$%^&*()_+-=[]{}|;:,.<>?';
            let password = '';
      
            for (let i = 0; i < length; i++) {
              const randomIndex = Math.floor(Math.random() * characters.length);
              password += characters.charAt(randomIndex);
            }
            
            this.hideNewPassword = false
            this.hideConfirmPassword = false
            this.password = this.confirm_password = password;
           
          }
    }))
})


