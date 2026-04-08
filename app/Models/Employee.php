class Employee extends Model
{
    use HasFactory;

    protected $fillable = [
        'first_name','last_name','email','phone_number',
        'hire_date','job_id','salary','manager_id','department_id'
    ];

    public function job()
    {
        return $this->belongsTo(Job::class);
    }

    public function department()
    {
        return $this->belongsTo(Department::class);
    }

    public function manager()
    {
        return $this->belongsTo(Employee::class, 'manager_id');
    }

    public function dependents()
    {
        return $this->hasMany(Dependent::class);
    }
}
