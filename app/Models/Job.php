class Job extends Model
{
    use HasFactory;

    protected $fillable = ['job_title','min_salary','max_salary'];

    public function employees()
    {
        return $this->hasMany(Employee::class);
    }
}
