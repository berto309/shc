document.addEventListener('alpine:init', () => {
    Alpine.data('createpersonal', () => ({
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

                const countryData = this.iti.getSelectedCountryData();
                this.countryCode  = countryData.iso2;
                this.$refs.phoneInput.addEventListener('countrychange', () => {
                    this.validatePhoneNumber();

                    const countryData = this.iti.getSelectedCountryData();
                    this.countryCode  = countryData.iso2;
        
                });
            
                const self = this;
                const userSelect = new Choices('#user-select', {
                    removeItemButton: true,
                    searchResultLimit: 10,
                    renderChoiceLimit: 10,
                    duplicateItemsAllowed: false,
                    noResultsText: 'No results found',
                    noChoicesText: 'No choices to choose from',
                    itemSelectText: 'Select',
                    searchPlaceholderValue: 'Search for estate owner',
                    placeholder: true,
                    placeholderValue: 'Select',
                    shouldSort: false,
                    searchFloor: 1,
                    allowHTML: true
                });
        
                // Load the first 10 users when the page loads
                fetch('../../includes/sys-admin/estate/api/getEstateOwnersLimitApi.php')
                    .then(response => response.json())
                    .then(data => {
        
                        data.forEach(user => {
                            userSelect.setChoices([{ value: user.id, label: user.text }], 'value', 'label', false);
                        });
                    })
                    .catch(error => {
                        console.log(error)
                    });
        
                // Search function to fetch users
                const searchUsers = (query) => {
                    fetch(`../../includes/sys-admin/estate/api/searchEstateOwnersApi.php?q=${query}`)
                        .then(response => response.json())
                        .then(data => {
                            userSelect.clearChoices();
                            userSelect.setChoices(data, 'id', 'text', true);
                        });
                };
        
                // Debounce function to throttle search requests
                const debounce = (func, delay) => {
                    let debounceTimer;
                    return function() {
                        const context = this;
                        const args = arguments;
                        clearTimeout(debounceTimer);
                        debounceTimer = setTimeout(() => func.apply(context, args), delay);
                    }
                };
        
                // Add event listener for searching users with debouncing
                userSelect.passedElement.element.addEventListener('search', debounce(function(event) {
                    if (event.detail.value.length >= 1) {
                        searchUsers(event.detail.value);
                    }
                }, 500));
        
                // Add event listener to get selected user
                userSelect.passedElement.element.addEventListener('change', function(event) {
                    const id = userSelect.getValue(true)
        
                    fetch(`../../includes/sys-admin/estate/api/getEstateOwnerApi.php?id=${id}`)
                        .then(response => response.json())
                        .then(data => {
        
                            let firstName = document.querySelector('#first_name')
                            let otherNames = document.querySelector('#other-names')
                            let lastName = document.querySelector('#last_name')
                            let email = document.querySelector('#email-address')
                            
                            let address = document.querySelector('#residential-address')
                            let country = document.querySelector('#country')
                            let ghanaPost = document.querySelector('#ghana_post')
                            let notifyVia = document.querySelector('#notify_via')
                            let idType = document.querySelector('#id_type')
                            let idNumber = document.querySelector('#id_number')
        
                            firstName.value = data.first_name
                            otherNames.value = data.other_names
                            lastName.value = data.last_name
                            email.value = data.email
                             this.phoneNumber = data.phone
                             this.countryCode = data.country_code
                             self.iti.setNumber(this.phoneNumber);
                            address.value = data.address
                            country.value = data.country
                            ghanaPost.value = data.ghana_post
                            notifyVia.value = data.notify_via
                            idType.value = data.id_type
                            idNumber.value = data.id_number
                        })
                        .catch(error => {
                            console.log(error)
                        });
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