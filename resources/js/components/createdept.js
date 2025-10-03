document.addEventListener('alpine:init', () => {
    Alpine.data('createdept', () => ({
        positions: [{ name: null, is_head: null }],
        isSubmitting: false,
        disableButton: false,
        init() {
      

       },
       addPosition() {
            this.positions.push({ title: '', description: '' })
        },
       removePosition(i) {
        if (this.positions.length > 1) {
            this.positions.splice(i, 1)
        }
    },
       }))
})