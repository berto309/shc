document.addEventListener('alpine:init', () => {
    Alpine.data('estates', () => ({
        singleYearSelected: false, 
        yearRangeSelected: false ,
        bill_amount: null,
        year_from: null,
        year_to: null,
        billing_type: null,
        billSelectChoice: null,
        init() {
            const self = this
            const billSelect = new Choices('#bill-select', {
                removeItemButton: true,
                searchResultLimit: 10,
                renderChoiceLimit: 10,
                duplicateItemsAllowed: false,
                noResultsText: 'No results found',
                noChoicesText: 'No choices to choose from',
                itemSelectText: 'Select',
                searchPlaceholderValue: 'Search for bill type',
                placeholder: true,
                placeholderValue: 'Select', 
                shouldSort: false,
                searchFloor: 1,
                allowHTML: true
            });

           

             // Load  bill types when the page load
            fetch('../../includes/sys-admin/billings/bill-types/api/getSingleBillRecurringBillTypesApi.php')
                .then(response => response.json())
                .then(data => {
             
                    this.billTypes = data.data

                    data.data.forEach(bill => {
                        billSelect.setChoices([{ value: bill.id, label: bill.name }], 'value', 'label', false);
                    });

                    this.billSelectChoice = billSelect
                })
                .catch(error => {
                    console.log(error)
                });

            
            
                // Add event listener to get the selected bill type 
                billSelect.passedElement.element.addEventListener('change', function(event) {
                        
                        const id = billSelect.getValue(true)
                    
                //  self.billTypeSelected(id)

                }); 

               
        },
        billTypes: [],
        imageUrl: null,
        client_id: null,
        estate_id: null,
        est_name: null,
        bill_type: null,
        openCreateBill: false,
        openDelete: false,
        billingSummary: {
            client: null,
            estate_name: null,
            bill_type: null,
            prop_class_rate: null,
            rate_multiplier: null,
            prop_class: null,
            plot_size: null,
            num_of_years: null,
            bill_total: null
        },
        responseMessage: null,
        user: null,
        data: [],
        reset() {
        this.billingSummary = {}
        this.$refs['bill_year'].value = ''                            
        
        },

        yearTypeSelected(e) {


            if(e.target.value === 'Single Year') {
                this.singleYearSelected = true
                this.yearRangeSelected = false
                this.bill_amount =  null,
                this.year_from = null
                this.year_to =  null
                this.billing_type = null

               

            } else if(e.target.value === 'Year Range') {
                this.singleYearSelected = false
                this.yearRangeSelected = true 
                
               

            } else {
                this.singleYearSelected = false
                this.yearRangeSelected = false 
                this.bill_amount =  null
                this.year_from = null
                this.year_to =  null
                this.billing_type = null
                
            }
        }, 

        billingTypeSelected(e) {
            if(e.target.value === 'Normal Bill') {
                this.bill_amount = null
            }
        },
        
        filterBillTypes(btype) {

            let billSelect = this.billSelectChoice

            let data = this.billTypes

            

            billSelect.clearStore()
         
            if(btype.length > 0) {
                
                filteredData = data.filter(item => item.name === btype)

                filteredData.forEach(d => {
                    billSelect.setChoices([{ value: d.id, label: d.name }], 'value', 'label', false);
                })
            } else {

               
                data.forEach(d => {
                    billSelect.setChoices([{ value: d.id, label: d.name }], 'value', 'label', false);
                })
            }
        },
  
         billTypeSelected(id){
          
            let billType = id
            let client = this.client_id
            let estate = this.estate_id

            // get bill summary data

            
                fetch(`../../includes/sys-admin/billings/api/getBillingSummaryApi.php?client_id=${client}&estate_id=${estate}&bill_type=${billType}`)
                .then(response => response.json())
                .then(data => {
                    this.billingSummary = data
                })
                .catch(error => {
                        console.log(error)
                });
        },
    showBill(id, est_name, owner_id){
        
        this.estate_id = id
        this.client_id = owner_id
        this.est_name = est_name
    },

    showPicture(est_name, url){
        this.est_name = est_name
        this.imageUrl = url
    },

  
    async setSession(id, name) {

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