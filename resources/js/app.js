import './bootstrap';
import moment from 'moment';
import 'flowbite';
import flatpickr from "flatpickr";
import "flatpickr/dist/flatpickr.min.css";




import timeout from '@victoryoalli/alpinejs-timeout'
Alpine.plugin(timeout)
window.moment = moment;


function initFlatpickr(){
    flatpickr(".datepicker", {
        mode: "range",
        static: true,
        monthSelectorType: "static",
        dateFormat: "d-m-Y",
        defaultDate: [new Date().setDate(new Date().getDate() - 6), new Date()],
        prevArrow:
          '<svg class="fill-current" width="7" height="11" viewBox="0 0 7 11"><path d="M5.4 10.8l1.4-1.4-4-4 4-4L5.4 0 0 5.4z" /></svg>',
        nextArrow:
          '<svg class="fill-current" width="7" height="11" viewBox="0 0 7 11"><path d="M1.4 10.8L0 9.4l4-4-4-4L1.4 0l5.4 5.4z" /></svg>',
        onReady: (selectedDates, dateStr, instance) => {
          // eslint-disable-next-line no-param-reassign
          instance.element.value = dateStr.replace("to", "-");
          const customClass = instance.element.getAttribute("data-class");
          instance.calendarContainer.classList.add(customClass);
        },
        onChange: (selectedDates, dateStr, instance) => {
          // eslint-disable-next-line no-param-reassign
          instance.element.value = dateStr.replace("to", "-");
        },
      });

      flatpickr(".form-datepicker", {
        mode: "single",
        static: true,
        monthSelectorType: "static",
        dateFormat: "d-m-Y",
        prevArrow:
          '<svg class="fill-current" width="7" height="11" viewBox="0 0 7 11"><path d="M5.4 10.8l1.4-1.4-4-4 4-4L5.4 0 0 5.4z" /></svg>',
        nextArrow:
          '<svg class="fill-current" width="7" height="11" viewBox="0 0 7 11"><path d="M1.4 10.8L0 9.4l4-4-4-4L1.4 0l5.4 5.4z" /></svg>',
      });

      flatpickr(".form-datepicker-week", {
        mode: "single",
        static: true,
        monthSelectorType: "static",
        dateFormat: "W-Y", // W for week number, Y for year
        prevArrow:
          '<svg class="fill-current" width="7" height="11" viewBox="0 0 7 11"><path d="M5.4 10.8l1.4-1.4-4-4 4-4L5.4 0 0 5.4z" /></svg>',
        nextArrow:
          '<svg class="fill-current" width="7" height="11" viewBox="0 0 7 11"><path d="M1.4 10.8L0 9.4l4-4-4-4L1.4 0l5.4 5.4z" /></svg>',
      });


}


document.addEventListener('livewire:initialized', () => {
    initFlatpickr();
})

document.addEventListener('livewire:navigated', () => {

    initFlatpickr();


});


