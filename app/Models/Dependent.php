class Dependent extends Model
{
    use HasFactory;

    protected $fillable = ['first_name','last_name','relationship','employee_id'];

    public function employee()
    {
        return $this->belongsTo(Employee::class);
    }
}
