document.addEventListener('alpine:init', () => {
    Alpine.data('createstaff', () => ({
        positions: [],
        hideConfirmPassword: true,
        phoneNumber: '',
        countryCode: '',
        errorMessage: '',
        iti: null,
        hideNewPassword: true,
        hideConfirmPassword: true,
        error: false,
        password: null,
        confirm_password: null,
        init() {
            this.iti = intlTelInput(this.$refs.phoneInput, {
                utilsScript: `./../../resources/js/utils.js`,
                    initialCountry: 'gh',
                    nationalMode: true,
                
            });

            const countryData = this.iti.getSelectedCountryData();
            this.countryCode  = countryData.iso2;
            this.$refs.phoneInput.addEventListener('countrychange', () => {
                this.validatePhoneNumber();

                const countryData = this.iti.getSelectedCountryData();
                this.countryCode  = countryData.iso2;
    
            });      
                    
        },
                         
        validatePhoneNumber() {
            const countryData = this.iti.getSelectedCountryData();
            if (this.iti.isValidNumber() && countryData && countryData.dialCode) {
            
                this.phoneNumber =  this.iti.getNumber()


                this.errorMessage = '';
            
            } else {
        
        
                let errorMaps = [
                'Invalid number',
                'Invalid country code',
                'Too short', 
                'Too long',
                'Invalid number'
            ];
            const errorCode = this.iti.getValidationError()
            this.phoneNumber = '';
            this.errorMessage = errorMaps[errorCode] || 'Invalid number'
            
            }

                    
            if (countryData && countryData.dialCode) {
            
                if(countryData.iso2 === 'gh') {
                    const dialCode = countryData.dialCode;
                    this.phoneNumber = this.phoneNumber.replace(`+${dialCode}`, '0').replace(countryData.dialCode, '0')
                    
                }
                
            }
        },         
        hasError() {
            
            return this.error = this.password !== this.confirm_password
        },
        getDepartmentPositions(e) {
            const id = e.target.value
   
            fetch(`../../includes/sys-admin/hr/staff/api/getPositionsByDepartmentApi.php?id=${id}`)
                                .then(response => response.json())
                                .then(data => {
                    
                                   if(data.success) {
                                        this.positions = data.data
                                    }
                                })
                                .catch(error => {
                                    console.log(error)
                                });
         }
        }))
})