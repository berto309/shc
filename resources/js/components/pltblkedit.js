document.addEventListener('alpine:init', () => {
    Alpine.data('pltblkedit', () => ({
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
                   searchPlaceholderValue: 'Search for estate location',
                   placeholder: true,
                   placeholderValue: 'Select', 
                   shouldSort: false,
                   searchFloor: 1,
                   allowHTML: true
       });

      
       

          
        fetch('../../includes/sys-admin/estate/api/getEstateCodesApi.php')
       .then(response => response.json())
       .then(data => {          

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