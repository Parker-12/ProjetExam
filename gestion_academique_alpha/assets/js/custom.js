$(document).ready(function() 
{
    
    
    $('.card').hide().fadeIn(500);
    
   
    setTimeout(function() 
    {
        $('.alert').fadeOut('slow');
    }, 3000);
    
    
    $('.btn-delete').on('click', function(e) 
    {
        if (!confirm('Êtes-vous sûr de vouloir supprimer cet élément ?')) 
        {
            e.preventDefault();
        }
    });
    
    
    $('#searchTable').on('keyup', function() 
    {
        var value = $(this).val().toLowerCase();
        $('table tbody tr').filter(function() 
        {
            $(this).toggle($(this).text().toLowerCase().indexOf(value) > -1);
        });
    });
    
    
    $('th.sortable').on('click', function() 
    {
        var table = $(this).parents('table').eq(0);
        var rows = table.find('tr:gt(0)').toArray().sort(comparer($(this).index()));
        this.asc = !this.asc;
        if (!this.asc) 
        {
            rows = rows.reverse();
        }
        for (var i = 0; i < rows.length; i++) 
        {
            table.append(rows[i]);
        }
        setIcon($(this), this.asc);
    });
    
    function comparer(index) 
    {
        return function(a, b) 
        {
            var valA = getCellValue(a, index);
            var valB = getCellValue(b, index);
            return $.isNumeric(valA) && $.isNumeric(valB) ? 
                valA - valB : valA.localeCompare(valB);
        };
    }
    
    function getCellValue(row, index) 
    {
        return $(row).children('td').eq(index).text();
    }
    
    function setIcon(element, asc) 
    {
        var icon = asc ? 'fa-sort-up' : 'fa-sort-down';
        element.find('i').remove();
        element.append(' <i class="fas ' + icon + '"></i>');
    }
    
    
    $('form').on('submit', function(e) 
    {
        var isValid = true;
        $(this).find('[required]').each(function() 
        {
            if ($(this).val() === '') 
            {
                $(this).addClass('is-invalid');
                isValid = false;
            } 
            else
            {
                $(this).removeClass('is-invalid');
            }
        });
        
        if (!isValid) 
        {
            e.preventDefault();
            alert('Veuillez remplir tous les champs obligatoires.');
        }
    });
    
    
    $('input, select, textarea').on('focus', function() 
    {
        $(this).removeClass('is-invalid');
    });
    
    
    $('input[type="tel"]').on('input', function() 
    {
        var value = $(this).val().replace(/\s/g, '');
        if (value.length > 2) 
        {
            value = value.match(/.{1,2}/g).join(' ');
        }
        $(this).val(value);
    });
    
    
    $('.uppercase').on('input', function() 
    {
        $(this).val($(this).val().toUpperCase());
    });
    
    
    $('.capitalize').on('input', function() 
    {
        var value = $(this).val();
        $(this).val(value.charAt(0).toUpperCase() + value.slice(1).toLowerCase());
    });
    
    
    $('.note-input').on('input', function() 
    {
        calculateAverage();
    });
    
    function calculateAverage() 
    {
        var total = 0;
        var count = 0;
        $('.note-input').each(function() 
        {
            var value = parseFloat($(this).val());
            if (!isNaN(value)) 
            {
                total += value;
                count++;
            }
        });
        var average = count > 0 ? (total / count).toFixed(2) : 0;
        $('#average-display').text(average);
    }
    
    
    var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
    var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) 
    {
        return new bootstrap.Tooltip(tooltipTriggerEl);
    });
    
    
    $('.toggle-password').on('click', function() 
    {
        var input = $(this).siblings('input');
        var type = input.attr('type') === 'password' ? 'text' : 'password';
        input.attr('type', type);
        $(this).find('i').toggleClass('fa-eye fa-eye-slash');
    });
    
    
    function updateStats() 
    {
        // Mise à jour des statistiques si nécessaire
        // Cette fonction peut être appelée périodiquement
    }
    
    
    $('.btn-print').on('click', function() 
    {
        window.print();
    });
    
    
    $('.btn-export-csv').on('click', function() 
    {
        var table = $(this).data('table');
        exportTableToCSV(table);
    });
    
    function exportTableToCSV(tableId) 
    {
        var csv = [];
        var rows = document.querySelectorAll(tableId + ' tr');
        
        for (var i = 0; i < rows.length; i++) 
        {
            var row = [], cols = rows[i].querySelectorAll('td, th');
            for (var j = 0; j < cols.length; j++)
            {
                row.push(cols[j].innerText);
            }
            csv.push(row.join(','));
        }
        
        downloadCSV(csv.join('\n'), 'export.csv');
    }
    
    function downloadCSV(csv, filename) 
    {
        var csvFile;
        var downloadLink;
        
        csvFile = new Blob([csv], {type: 'text/csv'});
        downloadLink = document.createElement('a');
        downloadLink.download = filename;
        downloadLink.href = window.URL.createObjectURL(csvFile);
        downloadLink.style.display = 'none';
        document.body.appendChild(downloadLink);
        downloadLink.click();
    }
    
    
    console.log('%c Gestion Académique 2026 ', 
                'background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; padding: 10px 20px; font-size: 16px; font-weight: bold;');
    console.log(' 2026  — Tous droits réservés.');
    
});


function confirmDelete(url) 
{
    if (confirm('Êtes-vous sûr de vouloir supprimer cet élément ?')) 
    {
        window.location.href = url;
    }
}


function showToast(message, type = 'success') 
{
    var bgClass = type === 'success' ? 'bg-success' : 
                  type === 'error' ? 'bg-danger' : 
                  type === 'warning' ? 'bg-warning' : 'bg-info';
    
    var toast = $('<div class="toast align-items-center text-white ' + bgClass + ' border-0" role="alert">')
        .append('<div class="d-flex"><div class="toast-body">' + message + '</div>' +
                '<button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button></div>');
    
    $('body').append(toast);
    var bsToast = new bootstrap.Toast(toast[0]);
    bsToast.show();
    
    setTimeout(function() 
    {
        toast.remove();
    }, 5000);
}
