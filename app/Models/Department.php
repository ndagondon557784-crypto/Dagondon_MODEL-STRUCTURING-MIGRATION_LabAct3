class Department extends Model
{
    use HasFactory;

    protected $fillable = ['department_name','location_id'];

    public function location()
    {
        return $this->belongsTo(Location::class);
    }

    public function employees()
    {
        return $this->hasMany(Employee::class);
    }
}
