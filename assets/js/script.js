document.querySelectorAll(".dropdown").forEach(dropdown => {
    dropdown.addEventListener("click", function (e) {
        e.stopPropagation();

        document.querySelectorAll(".dropdown").forEach(d => {
            if (d !== dropdown) d.classList.remove("active");
        });

        this.classList.toggle("active");
    });
});

document.addEventListener("click", () => {
    document.querySelectorAll(".dropdown").forEach(d => {
        d.classList.remove("active");
    });
});

document.addEventListener("DOMContentLoaded", function () {
  const ctx = document.getElementById('salesChart');

  if (window.myChart) {
    window.myChart.destroy();
  }

  window.myChart = new Chart(ctx, {
    type: 'line',
    data: {
      labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun'],
      datasets: [{
        label: 'Earnings',
        data: [12000, 15000, 18000, 22000, 25000, 28000],
        borderColor: '#3b82f6',
        borderWidth: 3,
        tension: 0.4,
        // borderDash: [6],
        pointRadius: 5
      }]
    },
    options: {
      plugins: {
        legend: {
          display: false
        }
      },
      scales: {
        x: {
          grid: {
            borderDash: [4, 4]
          }
        },
        y: {
          grid: {
            borderDash: [4, 4]
          }
        }
      }
    }
  });

  
  const ctx2 = document.getElementById('donutChart');

new Chart(ctx2, {
  type: 'doughnut',
  data: {
    labels: ['Gold', 'Silver', 'Diamond'],
    datasets: [{
      data: [45, 30, 25],
      backgroundColor: [
        '#c9a227',  // gold
        '#bdbdbd',  // silver
        '#9bd3e0'   // diamond (light blue)
      ],

      // 🔥 THIS CREATES GAP BETWEEN SEGMENTS
      borderWidth: 6,
      borderColor: '#fff',

      // 🔥 THIS MAKES RING THICKNESS
      cutout: '65%'
    }]
  },
  options: {
    responsive: true,
    plugins: {
      legend: {
        display: false // you already have custom legend
      }
    }
  }
});
});

function toggleMenu(e, el) {
  e.preventDefault();

  const submenu = el.nextElementSibling;

  submenu.classList.toggle("active");
  el.classList.toggle("active");
}

function setActive(event, el) {
    // event.preventDefault();

    document.querySelectorAll('.menu-item').forEach(item => {
        item.classList.remove('active');
    });

    el.classList.add('active');
}



function deleteRow(element) {
  // get the row (tr)
  const row = element.closest("tr");

  // optional confirm
  if (confirm("Are you sure you want to delete this packet?")) {
    row.remove();
  }
}
function goBack() {
  window.location.href = "packet.php"; // your packets page
}

function toggleMenu(event, el) {
  event.preventDefault();

  const submenu = el.nextElementSibling;

  // Close others
  document.querySelectorAll('.submenu').forEach(menu => {
    if (menu !== submenu) {
      menu.classList.remove('active');
    }
  });

  // Toggle current
  submenu.classList.toggle('active');
}


