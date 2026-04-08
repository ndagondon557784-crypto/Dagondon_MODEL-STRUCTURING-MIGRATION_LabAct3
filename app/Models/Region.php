class Region extends Model
{
    use HasFactory;

    protected $fillable = ['region_name'];

    public function countries()
    {
        return $this->hasMany(Country::class);
    }
}
