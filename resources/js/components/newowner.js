document.addEventListener('alpine:init', () => {
    Alpine.data('newowner', () => ({
        phoneNumber: '',
        countryCode: '',
        responseMessage: '',
        errorMessage: '',
        iti: null,
        init() {

            
            this.iti = intlTelInput(this.$refs.phoneInput, {
                utilsScript: `./../../resources/js/utils.js`,
                 initialCountry: 'gh',
                 nationalMode: true,
               
            });

             this.$refs.phoneInput.addEventListener('countrychange', () => {
                this.validatePhoneNumber();

                const countryData = this.iti.getSelectedCountryData();
                this.countryCode  = countryData.iso2;
    
            });

            const self = this;


            const countrySelect = new Choices('#country-select', {
                        removeItemButton: true,
                        searchResultLimit: 10,
                        duplicateItemsAllowed: false,
                        noResultsText: 'No results found',
                        noChoicesText: 'No choices to choose from',
                        itemSelectText: 'Select',
                        searchPlaceholderValue: 'Search for country',
                        placeholder: true,
                        placeholderValue: 'Select', 
                        shouldSort: false,
                        searchFloor: 1,
                        allowHTML: true
            });

             // Load  countries when the page load
                fetch('../../includes/sys-admin/countries/getCountries.php')
                .then(response => response.json())
                .then(data => {
                    
                    const countries = Object.values(data.data);

                    countries.forEach(country => {
                        countrySelect.setChoices([{ value: country, label: country }], 'value', 'label', false);
                    });
                })
                .catch(error => {
                    console.log(error)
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
            }
      
       
}))
})