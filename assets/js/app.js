// Shared client-side validation and helper functions

function confirmAction(message) {
  return window.confirm(message);
}

function printTicket() {
  window.print();
}

function validateSearchForm(event) {
  const source = document.getElementById('source').value.trim();
  const destination = document.getElementById('destination').value.trim();
  const date = document.getElementById('date').value;

  if (!source || !destination || !date) {
    alert('Please fill in all search fields.');
    event.preventDefault();
    return false;
  }

  if (source.toLowerCase() === destination.toLowerCase()) {
    alert('Source and destination cannot be the same.');
    event.preventDefault();
    return false;
  }

  return true;
}

function initAutocomplete(id, list) {
  const element = document.getElementById(id);
  if (!element) return;

  const datalist = document.createElement('datalist');
  datalist.id = `${id}-list`;

  list.forEach((item) => {
    const option = document.createElement('option');
    option.value = item;
    datalist.appendChild(option);
  });

  element.setAttribute('list', datalist.id);
  element.parentNode.insertBefore(datalist, element.nextSibling);
}

document.addEventListener('DOMContentLoaded', () => {
  const stations = [
    'Delhi', 'Mumbai', 'Kolkata', 'Chennai', 'Bangalore', 'Hyderabad',
    'Pune', 'Ahmedabad', 'Jaipur', 'Lucknow', 'Kanpur', 'Nagpur',
    'Indore', 'Thane', 'Bhopal', 'Visakhapatnam', 'Patna', 'Vadodara',
    'Ghaziabad', 'Ludhiana', 'Agra', 'Nashik', 'Gurgaon', 'Goa',
    'Chandigarh', 'Guwahati', 'Varanasi', 'Mysore', 'Mangalore'
  ];

  initAutocomplete('source', stations);
  initAutocomplete('destination', stations);

  const searchForm = document.getElementById('searchForm');
  if (searchForm) {
    searchForm.addEventListener('submit', validateSearchForm);
  }
});
