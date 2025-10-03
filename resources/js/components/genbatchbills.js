document.addEventListener('alpine:init', () => {
    Alpine.data('genbatchbills', () => ({
        disableButton: false,
        init() {
       const self = this;


       const estateSelect = new Choices('#estate-select', {
                   removeItemButton: true,
                   searchResultLimit: 10,
                   renderChoiceLimit: 10,
                   duplicateItemsAllowed: false,
                   noResultsText: 'No results found',
                   noChoicesText: 'No choices to choose from',
                   itemSelectText: 'Select',
                   searchPlaceholderValue: 'Search for estate or select All',
                   placeholder: true,
                   placeholderValue: 'Select', 
                   shouldSort: false,
                   searchFloor: 1,
                   allowHTML: true
       });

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
          fetch('../../includes/sys-admin/billings/bill-types/api/getRecurringBillTypesApi.php')
          .then(response => response.json())
          .then(data => {
       
              this.billTypes = data.data

              data.data.forEach(bill => {
                  billSelect.setChoices([{ value: bill.id, label: bill.name }], 'value', 'label', false);
              });
          })
          .catch(error => {
              console.log(error)
          });

          
        fetch('../../includes/sys-admin/estate/api/getEstateCodesApi.php')
       .then(response => response.json())
       .then(data => {

          
           estateSelect.setChoices([{ value: 'All', label: 'All' }], 'value', 'label', false);
          

           data.data.forEach(est => {
               estateSelect.setChoices([{ value: est.id, label: est.name }], 'value', 'label', false);
           });
       })
       .catch(error => {
           console.log(error)
       });

   
    

       }
       }))
})