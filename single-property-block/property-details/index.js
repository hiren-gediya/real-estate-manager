

class PropertyDetails {
  constructor(element) {
    this.$element = $(element);
    this.$paragraph = this.$element.find('p');
    this.init();
  }

  init() {
    this.$paragraph.show();
  }
}


