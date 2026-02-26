            </main>
        </div>
    </div>

    
    <footer class="text-center py-3 mt-5" style="margin-left: 240px; background: #f8f9fa;">
        <p class="mb-0 text-muted">
            &copy; 2026  — Tous droits réservés.
        </p>
    </footer>

    
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <script src="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/js/adminlte.min.js"></script>
    
    <script src="assets/js/custom.js"></script>
    
    <script>
        
        function confirmDelete(url) 
        {
            if (confirm('Êtes-vous sûr de vouloir supprimer cet élément ?')) 
            {
                window.location.href = url;
            }
        }
        
        
        $(document).ready(function() 
        {
            $('.card').hide().fadeIn(500);
            
            
            setTimeout(function() 
            {
                $('.alert').fadeOut('slow');
            }, 3000);
        });
    </script>
</body>
</html>
